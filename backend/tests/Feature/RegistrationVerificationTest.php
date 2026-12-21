<?php

namespace Tests\Feature;

use App\Jobs\SendRegistrationCode;
use App\Models\User;
use App\Services\RegistrationCodeService;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class RegistrationVerificationTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['sanctum.stateful' => ['localhost:5173']]);
        $this->withHeader('Origin', 'http://localhost:5173');
    }

    public function test_registration_requires_a_code_and_creates_no_account_without_one(): void
    {
        $this->postJson('/api/register', $this->payload())
            ->assertUnprocessable()
            ->assertJsonValidationErrors('code');

        $this->assertDatabaseCount('users', 0);
    }

    public function test_verified_email_creates_an_account_and_consumes_the_code(): void
    {
        $code = $this->registrationCode('member@example.com');

        $this->postJson('/api/register', [...$this->payload(), 'code' => $code])
            ->assertCreated()
            ->assertJsonPath('user.email', 'member@example.com');

        $this->assertDatabaseHas('users', ['email' => 'member@example.com']);
        $this->assertNotNull(User::where('email', 'member@example.com')->firstOrFail()->email_verified_at);

        $this->postJson('/api/register', [...$this->payload(), 'code' => $code])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('code');
    }

    public function test_verified_google_account_can_add_a_password_without_creating_another_user(): void
    {
        $user = User::factory()->create([
            'email' => 'member@example.com',
            'firebase_uid' => 'google-user-id',
            'password' => null,
            'name' => 'Original Name',
        ]);
        $code = $this->registrationCode($user->email);

        $this->postJson('/api/register', [...$this->payload(), 'code' => $code])
            ->assertOk()
            ->assertJsonPath('user.id', $user->id)
            ->assertJsonPath('user.name', 'Original Name');

        $this->assertDatabaseCount('users', 1);
        $this->assertSame('google-user-id', $user->fresh()->firebase_uid);
        $this->assertTrue(Hash::check('correct-horse-battery', $user->fresh()->password));
        $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => 'correct-horse-battery',
        ])->assertOk()->assertJsonPath('user.id', $user->id);
    }

    public function test_registration_cannot_replace_an_existing_password(): void
    {
        $user = User::factory()->create([
            'email' => 'member@example.com',
            'password' => 'existing-password',
        ]);
        $code = $this->registrationCode($user->email);

        $this->postJson('/api/register', [...$this->payload(), 'code' => $code])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('email');

        $this->assertTrue(Hash::check('existing-password', $user->fresh()->password));
        $this->assertDatabaseCount('users', 1);
    }

    public function test_code_is_bound_to_the_requested_email(): void
    {
        $code = $this->registrationCode('other@example.com');

        $this->postJson('/api/register', [...$this->payload(), 'code' => $code])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('code');

        $this->assertDatabaseCount('users', 0);
    }

    public function test_expired_code_cannot_create_an_account(): void
    {
        $code = $this->registrationCode('member@example.com');
        $this->travel(11)->minutes();

        $this->postJson('/api/register', [...$this->payload(), 'code' => $code])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('code');

        $this->assertDatabaseCount('users', 0);
    }

    public function test_repeated_wrong_codes_block_further_verification(): void
    {
        $this->withoutMiddleware(ThrottleRequests::class);
        $code = $this->registrationCode('member@example.com');
        $wrongCode = $code === '000000' ? '111111' : '000000';

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->postJson('/api/register', [...$this->payload(), 'code' => $wrongCode])
                ->assertUnprocessable()
                ->assertJsonValidationErrors('code');
        }

        $this->postJson('/api/register', [...$this->payload(), 'code' => $code])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('code');
        $this->assertDatabaseCount('users', 0);
    }

    public function test_repeated_code_requests_are_limited(): void
    {
        config(['mail.mailers.resend_smtp.password' => 'testing']);
        Queue::fake([SendRegistrationCode::class]);

        $this->postJson('/api/register/code', ['email' => 'member@example.com'])->assertAccepted();
        $this->postJson('/api/register/code', ['email' => 'member@example.com'])->assertAccepted();

        Queue::assertPushed(SendRegistrationCode::class, 1);
    }

    public function test_registration_code_sends_are_limited_per_email(): void
    {
        $this->withoutMiddleware(ThrottleRequests::class);
        config(['mail.mailers.resend_smtp.password' => 'testing']);
        Queue::fake([SendRegistrationCode::class]);

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->postJson('/api/register/code', ['email' => 'member@example.com'])->assertAccepted();
            $this->travel(61)->seconds();
        }

        $this->postJson('/api/register/code', ['email' => 'member@example.com'])->assertTooManyRequests();
        Queue::assertPushed(SendRegistrationCode::class, 5);
    }

    public function test_registration_email_has_large_html_text_and_a_plain_text_fallback(): void
    {
        config(['mail.mailers.resend_smtp' => ['transport' => 'array', 'password' => 'testing']]);
        $code = $this->registrationCode('member@example.com');

        (new SendRegistrationCode('member@example.com', $code, 'my'))
            ->handle(app(RegistrationCodeService::class));

        $message = Mail::mailer('resend_smtp')->getSymfonyTransport()
            ->messages()->first()->getOriginalMessage();
        $this->assertStringContainsString('font-size:40px', $message->getHtmlBody());
        $this->assertStringContainsString('font-size:22px', $message->getHtmlBody());
        $this->assertStringContainsString($code, $message->getHtmlBody());
        $this->assertStringContainsString('အကောင့်အတည်ပြုကုဒ်', $message->getHtmlBody());
        $this->assertStringContainsString($code, $message->getTextBody());
    }

    private function payload(): array
    {
        return [
            'name' => 'Test User',
            'email' => 'member@example.com',
            'password' => 'correct-horse-battery',
            'password_confirmation' => 'correct-horse-battery',
        ];
    }
}
