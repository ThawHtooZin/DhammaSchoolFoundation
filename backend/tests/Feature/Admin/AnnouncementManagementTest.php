<?php

namespace Tests\Feature\Admin;

use App\Models\Announcement;
use App\Models\ManagementAccount;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AnnouncementManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_management_account_can_create_view_edit_and_delete_announcements(): void
    {
        Storage::fake('public');
        $admin = $this->managementAccountWith([
            'announcements.view',
            'announcements.create',
            'announcements.update',
            'announcements.delete',
        ]);
        $this->actingAs($admin, 'management');

        $this->get(route('admin.announcements.index'))->assertOk();
        $this->get(route('admin.announcements.create'))->assertOk();
        $this->post(route('admin.announcements.store'), [
            'title' => 'School holiday',
            'content' => 'The school will be closed on Monday.',
            'status' => '1',
            'publish_at' => '2030-01-02T03:04',
            'image' => UploadedFile::fake()->image('holiday.jpg'),
        ])->assertRedirect();

        $announcement = Announcement::query()->where('title', 'School holiday')->firstOrFail();
        $this->assertSame($admin->id, $announcement->created_by);
        $this->assertTrue($announcement->status);
        $this->assertSame('2030-01-02 03:04:00', $announcement->publish_at->format('Y-m-d H:i:s'));
        Storage::disk('public')->assertExists($announcement->image);

        $this->get(route('admin.announcements.show', $announcement))
            ->assertOk()
            ->assertSee('The school will be closed on Monday.');
        $this->get(route('admin.announcements.edit', $announcement))->assertOk();

        $image = $announcement->image;
        $this->patch(route('admin.announcements.update', $announcement), [
            'title' => 'Updated school holiday',
            'content' => 'The school will be closed on Tuesday.',
            'status' => '0',
            'publish_at' => '',
            'remove_image' => '1',
        ])->assertRedirect(route('admin.announcements.show', $announcement));

        $announcement->refresh();
        $this->assertSame('Updated school holiday', $announcement->title);
        $this->assertFalse($announcement->status);
        $this->assertNull($announcement->publish_at);
        $this->assertNull($announcement->image);
        Storage::disk('public')->assertMissing($image);

        $this->delete(route('admin.announcements.destroy', $announcement))
            ->assertRedirect(route('admin.announcements.index'));
        $this->assertDatabaseMissing('announcements', ['id' => $announcement->id]);
    }

    public function test_announcement_actions_require_their_module_permissions(): void
    {
        $admin = $this->managementAccountWith(['announcements.view']);
        $announcement = Announcement::query()->create([
            'title' => 'Existing announcement',
            'content' => 'Announcement content.',
            'status' => false,
        ]);
        $this->actingAs($admin, 'management');

        $this->get(route('admin.announcements.index'))
            ->assertOk()
            ->assertDontSee('Add announcement');
        $this->get(route('admin.announcements.show', $announcement))->assertOk();
        $this->get(route('admin.announcements.create'))->assertForbidden();
        $this->get(route('admin.announcements.edit', $announcement))->assertForbidden();
        $this->patch(route('admin.announcements.update', $announcement), [
            'title' => 'Changed',
            'content' => 'Changed content.',
            'status' => '1',
        ])->assertForbidden();
        $this->delete(route('admin.announcements.destroy', $announcement))->assertForbidden();
    }

    public function test_announcement_fields_are_validated(): void
    {
        $admin = $this->managementAccountWith(['announcements.create']);
        $this->actingAs($admin, 'management');

        $this->post(route('admin.announcements.store'), [
            'title' => '',
            'content' => '',
            'status' => 'active',
            'publish_at' => 'not-a-date',
            'image' => UploadedFile::fake()->create('not-an-image.txt', 10, 'text/plain'),
        ])->assertSessionHasErrors(['title', 'content', 'status', 'publish_at', 'image']);
    }

    /**
     * @param  list<string>  $permissions
     */
    private function managementAccountWith(array $permissions): ManagementAccount
    {
        $role = Role::findOrCreate('Announcement Manager '.fake()->uuid(), 'management');
        $role->syncPermissions(array_map(
            fn (string $name) => Permission::findOrCreate($name, 'management'),
            $permissions,
        ));
        $admin = ManagementAccount::create([
            'name' => 'Announcement Manager',
            'email' => fake()->unique()->safeEmail(),
            'password' => Hash::make('correct-horse-battery'),
        ]);
        $admin->assignRole($role);

        return $admin;
    }
}
