<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class UserAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['sanctum.stateful' => ['localhost:5173']]);
        $this->withHeader('Origin', 'http://localhost:5173');
    }

    public function test_a_user_can_register_and_receive_an_authenticated_session(): void
    {
        $response = $this->postJson('/api/register', [
            'name' => 'Test User',
            'email' => 'user@example.com',
            'code' => $this->registrationCode('user@example.com'),
            'password' => 'correct-horse-battery',
            'password_confirmation' => 'correct-horse-battery',
        ]);

        $response
            ->assertCreated()
            ->assertJsonStructure([
                'message',
                'user' => ['id', 'name', 'email'],
            ])
            ->assertJsonMissingPath('token')
            ->assertJsonMissingPath('user.password');

        $this->assertAuthenticatedAs(User::where('email', 'user@example.com')->first());
        $this->assertDatabaseHas('users', [
            'email' => 'user@example.com',
            'firebase_uid' => null,
        ]);
    }

    public function test_a_user_can_log_in_and_log_out_with_a_session(): void
    {
        $user = User::factory()->create([
            'email' => 'user@example.com',
            'password' => 'correct-horse-battery',
        ]);

        $login = $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => 'correct-horse-battery',
        ])->assertOk();

        $login->assertJsonPath('user.email', $user->email)
            ->assertJsonMissingPath('token');
        $this->assertAuthenticatedAs($user);
        $this->getJson('/api/user')
            ->assertOk()
            ->assertJsonPath('user.email', $user->email);

        $this->postJson('/api/logout')->assertOk();

        Auth::forgetGuards();
        $this->getJson('/api/user')->assertUnauthorized();
    }

    public function test_login_rejects_an_incorrect_password(): void
    {
        User::factory()->create([
            'email' => 'user@example.com',
            'password' => 'correct-horse-battery',
        ]);

        $this->postJson('/api/login', [
            'email' => 'user@example.com',
            'password' => 'incorrect-password',
        ])->assertUnauthorized();
    }
}
