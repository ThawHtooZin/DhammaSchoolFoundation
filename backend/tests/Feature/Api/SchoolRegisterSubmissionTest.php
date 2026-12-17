<?php

namespace Tests\Feature\Api;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class SchoolRegisterSubmissionTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_receive_401_without_creating_a_register(): void
    {
        $this->postJson('/api/school-registers')
            ->assertUnauthorized();

        $this->assertDatabaseCount('school_register_submissions', 0);
    }

    public function test_signed_in_user_can_submit_a_register_with_a_private_signature_and_ordered_rows(): void
    {
        $this->actingAs(User::factory()->create(), 'web');
        Storage::fake('local');
        $key = (string) Str::uuid();
        $response = $this->post('/api/school-registers', $this->submissionPayload(), [
            'Accept' => 'application/json',
            'Idempotency-Key' => $key,
        ]);

        $response->assertCreated()
            ->assertJsonStructure(['data' => ['id', 'submitted_at'], 'message'])
            ->assertJsonMissingPath('data.school_name')
            ->assertJsonMissingPath('data.signature_path');

        $submissionId = $response->json('data.id');
        $this->assertDatabaseHas('school_register_submissions', [
            'id' => $submissionId,
            'academic_year' => '2026-2027',
            'school_name' => 'မေတ္တာကျောင်း',
            'township' => 'မင်္ဂလာဒုံ',
            'idempotency_key' => $key,
        ]);
        $this->assertDatabaseHas('school_register_rows', [
            'school_register_id' => $submissionId,
            'position' => 2,
            'class_name' => 'အတန်း ၁',
            'teacher_name' => 'ဆရာမ ခင်',
        ]);

        $signaturePath = DB::table('school_register_submissions')->where('id', $submissionId)->value('signature_path');
        Storage::disk('local')->assertExists($signaturePath);

        $this->getJson('/api/school-registers')->assertStatus(405);
        $this->getJson("/api/school-registers/{$submissionId}")->assertNotFound();
        $this->patchJson("/api/school-registers/{$submissionId}", [])->assertNotFound();
    }

    public function test_signed_in_user_can_submit_a_register_with_one_class(): void
    {
        $this->actingAs(User::factory()->create(), 'web');
        Storage::fake('local');
        $payload = $this->submissionPayload();
        $payload['class_count'] = '1';
        $payload['rows'] = [$payload['rows'][1]];

        $response = $this->post('/api/school-registers', $payload, [
            'Accept' => 'application/json',
            'Idempotency-Key' => (string) Str::uuid(),
        ])->assertCreated();

        $this->assertDatabaseCount('school_register_rows', 1);
        $this->assertDatabaseHas('school_register_rows', [
            'school_register_id' => $response->json('data.id'),
            'position' => 1,
            'class_name' => 'အတန်း ၁',
        ]);
    }

    public function test_register_without_class_rows_returns_422(): void
    {
        $this->actingAs(User::factory()->create(), 'web');
        Storage::fake('local');
        $payload = $this->submissionPayload();
        $payload['rows'] = [];

        $this->post('/api/school-registers', $payload, [
            'Accept' => 'application/json',
            'Idempotency-Key' => (string) Str::uuid(),
        ])->assertUnprocessable()->assertJsonValidationErrors(['rows']);

        $this->assertDatabaseCount('school_register_submissions', 0);
    }

    public function test_identical_retry_returns_the_original_receipt_without_creating_a_duplicate(): void
    {
        $this->actingAs(User::factory()->create(), 'web');
        Storage::fake('local');
        $key = (string) Str::uuid();
        $payload = $this->submissionPayload();

        $first = $this->post('/api/school-registers', $payload, [
            'Accept' => 'application/json',
            'Idempotency-Key' => $key,
        ])->assertCreated();

        $retry = $this->post('/api/school-registers', $payload, [
            'Accept' => 'application/json',
            'Idempotency-Key' => $key,
        ])->assertOk();

        $this->assertSame($first->json('data.id'), $retry->json('data.id'));
        $this->assertDatabaseCount('school_register_submissions', 1);
        $this->assertDatabaseCount('school_register_rows', 3);
    }

    public function test_database_failure_rolls_back_rows_and_removes_the_stored_signature(): void
    {
        $this->actingAs(User::factory()->create(), 'web');
        Storage::fake('local');
        DB::statement("CREATE TRIGGER reject_school_register_row BEFORE INSERT ON school_register_rows BEGIN SELECT RAISE(ABORT, 'forced row failure'); END");

        $this->post('/api/school-registers', $this->submissionPayload(), [
            'Accept' => 'application/json',
            'Idempotency-Key' => (string) Str::uuid(),
        ])->assertServerError();

        $this->assertDatabaseCount('school_register_submissions', 0);
        $this->assertDatabaseCount('school_register_rows', 0);
        $this->assertSame([], Storage::disk('local')->allFiles());
    }

    public function test_signed_in_submissions_are_rate_limited(): void
    {
        $this->actingAs(User::factory()->create(), 'web');
        Storage::fake('local');
        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post('/api/school-registers', $this->submissionPayload(), [
                'Accept' => 'application/json',
                'Idempotency-Key' => (string) Str::uuid(),
            ])->assertCreated();
        }

        $this->post('/api/school-registers', $this->submissionPayload(), [
            'Accept' => 'application/json',
            'Idempotency-Key' => (string) Str::uuid(),
        ])->assertStatus(429);
    }

    public function test_reusing_a_key_with_changed_content_returns_a_conflict(): void
    {
        $this->actingAs(User::factory()->create(), 'web');
        Storage::fake('local');
        $key = (string) Str::uuid();
        $payload = $this->submissionPayload();
        $this->post('/api/school-registers', $payload, ['Accept' => 'application/json', 'Idempotency-Key' => $key])->assertCreated();
        $payload['phone'] = '09 999999999';

        $this->post('/api/school-registers', $payload, ['Accept' => 'application/json', 'Idempotency-Key' => $key])->assertStatus(409);
        $this->assertDatabaseCount('school_register_submissions', 1);
    }

    public function test_invalid_submission_is_rejected_without_creating_a_record(): void
    {
        $this->actingAs(User::factory()->create(), 'web');
        Storage::fake('local');
        $payload = $this->submissionPayload();
        $payload['school_name'] = '';
        $payload['signature_image'] = UploadedFile::fake()->create('notes.txt', 4, 'text/plain');

        $this->post('/api/school-registers', $payload, [
            'Accept' => 'application/json',
            'Idempotency-Key' => (string) Str::uuid(),
        ])->assertUnprocessable()->assertJsonValidationErrors(['school_name', 'signature_image']);
        $this->assertDatabaseCount('school_register_submissions', 0);
    }

    public function test_village_is_optional_for_school_registration(): void
    {
        $this->actingAs(User::factory()->create(), 'web');
        Storage::fake('local');
        $payload = $this->submissionPayload();
        unset($payload['village']);

        $response = $this->post('/api/school-registers', $payload, [
            'Accept' => 'application/json',
            'Idempotency-Key' => (string) Str::uuid(),
        ])->assertCreated();

        $this->assertDatabaseHas('school_register_submissions', [
            'id' => $response->json('data.id'),
            'village' => null,
            'school_name' => 'မေတ္တာကျောင်း',
        ]);
    }

    /** @return array<string, mixed> */
    private function submissionPayload(): array
    {
        return [
            'academic_year' => '2026-2027',
            'application_date' => '2026-12-12',
            'school_name' => 'မေတ္တာကျောင်း',
            'village' => 'အောင်ရွာ',
            'township' => 'မင်္ဂလာဒုံ',
            'state_region' => 'ရန်ကုန်တိုင်းဒေသကြီး',
            'established_year' => '1998',
            'class_count' => '8',
            'student_count' => '125',
            'school_address' => 'ရန်ကုန်မြို့',
            'phone' => '09 123456789',
            'signatory_name' => 'ဒေါ်ခင်',
            'signatory_role' => 'ကျောင်းတာဝန်ခံ',
            'signature_image' => UploadedFile::fake()->image('signature.png'),
            'rows' => [
                ['class_name' => 'အတန်း မူကြို'],
                ['class_name' => 'အတန်း ၁', 'male_student_count' => '4', 'female_student_count' => '5', 'total_student_count' => '9', 'teacher_name' => 'ဆရာမ ခင်'],
                ['class_name' => '', 'male_student_count' => '', 'female_student_count' => '', 'total_student_count' => '', 'teacher_name' => '', 'teacher_training_status' => '', 'remarks' => ''],
            ],
        ];
    }
}
