<?php

namespace Tests\Feature\Admin;

use App\Models\ManagementAccount;
use App\Models\SchoolRegisterSubmission;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class SchoolRegisterDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_school_register_routes_require_the_view_permission(): void
    {
        $submission = $this->submission();
        $admin = $this->managementAccountWith([]);
        $this->actingAs($admin, 'management');

        $this->get(route('admin.school-registers.index'))->assertForbidden();
        $this->get(route('admin.school-registers.show', $submission))->assertForbidden();
        $this->get(route('admin.school-registers.signature', $submission))->assertForbidden();
    }

    public function test_staff_can_list_view_and_print_a_submission_without_mutation_controls(): void
    {
        Storage::fake('local');
        $submission = $this->submission();
        Storage::disk('local')->put($submission->signature_path, 'signature-bytes');
        $admin = $this->managementAccountWith(['school-registers.view']);
        $this->actingAs($admin, 'management');

        $this->get(route('admin.school-registers.index'))
            ->assertOk()
            ->assertSee($submission->school_name)
            ->assertSee(route('admin.school-registers.show', $submission), false);
        $this->get(route('admin.school-registers.show', $submission))
            ->assertOk()
            ->assertSee('Print both pages')
            ->assertSee('School application')
            ->assertSee('Class register')
            ->assertSee($submission->village)
            ->assertSee((string) $submission->student_count)
            ->assertSee($submission->rows()->first()->teacher_name)
            ->assertDontSee('Edit')
            ->assertDontSee('Delete')
            ->assertDontSee($submission->signature_path);
        $this->get(route('admin.school-registers.signature', $submission))->assertOk();
    }

    private function submission(): SchoolRegisterSubmission
    {
        $submission = SchoolRegisterSubmission::query()->create([
            'academic_year' => '2026-2027', 'application_date' => '2026-12-12',
            'school_name' => 'မေတ္တာကျောင်း', 'village' => 'အောင်ရွာ',
            'township' => 'မင်္ဂလာဒုံ', 'state_region' => 'ရန်ကုန်တိုင်းဒေသကြီး',
            'established_year' => '1998', 'class_count' => 8, 'student_count' => 125,
            'school_address' => 'ရန်ကုန်မြို့', 'phone' => '09123456789',
            'signatory_name' => 'ဒေါ်ခင်', 'signatory_role' => 'ကျောင်းတာဝန်ခံ',
            'signature_path' => 'school-register-signatures/signature.png',
            'idempotency_key' => fake()->uuid(), 'request_hash' => str_repeat('a', 64),
        ]);
        $submission->rows()->create(['position' => 1, 'class_name' => 'အတန်း ၁', 'teacher_name' => 'ဆရာမ ခင်']);

        return $submission;
    }

    private function managementAccountWith(array $permissions): ManagementAccount
    {
        $role = Role::findOrCreate('School Register Viewer '.fake()->uuid(), 'management');
        $role->syncPermissions(array_map(fn (string $name) => Permission::findOrCreate($name, 'management'), $permissions));
        $admin = ManagementAccount::create([
            'name' => 'School Register Viewer', 'email' => fake()->unique()->safeEmail(),
            'password' => Hash::make('correct-horse-battery'),
        ]);
        $admin->assignRole($role);

        return $admin;
    }
}
