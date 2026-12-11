<?php

namespace Tests\Feature\Admin\Media;

use App\Models\MagazineIssue;
use App\Models\ManagementAccount;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class MagazineManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_manager_can_create_bilingual_magazine_issue_with_pdf_and_cover(): void
    {
        Storage::fake('public');
        $account = $this->manager(['media-magazines.view', 'media-magazines.create']);
        $this->actingAs($account, 'management');

        $response = $this->post(route('admin.media.magazines.store'), [
            'title_en' => 'Spring issue', 'title_my' => 'နွေဦးစာစောင်',
            'summary_en' => 'School news', 'summary_my' => 'ကျောင်းသတင်း',
            'publication_date' => '2026-05-01', 'sort_order' => 0, 'is_published' => '1',
            'pdf' => UploadedFile::fake()->createWithContent('spring.pdf', "%PDF-1.4\nmedia issue"),
            'cover' => UploadedFile::fake()->image('cover.jpg', 40, 40),
        ]);

        $issue = MagazineIssue::query()->firstOrFail();
        $response->assertRedirect(route('admin.media.magazines.show', $issue));
        $this->assertTrue($issue->is_published);
        Storage::disk('public')->assertExists($issue->pdf_path);
        Storage::disk('public')->assertExists($issue->cover_path);
    }

    public function test_issue_cannot_be_published_without_a_pdf(): void
    {
        $account = $this->manager(['media-magazines.create']);
        $this->actingAs($account, 'management');

        $this->post(route('admin.media.magazines.store'), [
            'title_en' => 'No file', 'title_my' => 'ဖိုင်မရှိ', 'publication_date' => '2026-05-01', 'sort_order' => 0, 'is_published' => '1',
        ])->assertSessionHasErrors('pdf');
        $this->assertDatabaseCount('magazine_issues', 0);
    }

    private function manager(array $permissions): ManagementAccount
    {
        $role = Role::findOrCreate('Magazine Manager '.fake()->uuid(), 'management');
        $role->syncPermissions(array_map(fn (string $name) => Permission::findOrCreate($name, 'management'), $permissions));
        $account = ManagementAccount::create(['name' => 'Magazine Manager', 'email' => fake()->unique()->safeEmail(), 'password' => Hash::make('secret')]);
        $account->assignRole($role);
        return $account;
    }
}
