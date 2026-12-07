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
            'media_files' => [UploadedFile::fake()->image('holiday.jpg')],
            'media_order' => ['upload:0' => 0],
            'thumbnail_selection' => 'upload:0',
        ])->assertRedirect();

        $announcement = Announcement::query()->where('title', 'School holiday')->firstOrFail();
        $this->assertSame($admin->id, $announcement->created_by);
        $this->assertTrue($announcement->status);
        $this->assertSame('2030-01-02 03:04:00', $announcement->publish_at->format('Y-m-d H:i:s'));
        $attachment = $announcement->media()->firstOrFail();
        Storage::disk('public')->assertExists($attachment->storage_path);
        $this->assertSame($attachment->storage_path, $announcement->thumbnail);

        $this->get(route('admin.announcements.show', $announcement))
            ->assertOk()
            ->assertSee('The school will be closed on Monday.');
        $this->get(route('admin.announcements.edit', $announcement))->assertOk();

        $image = $attachment->storage_path;
        $this->patch(route('admin.announcements.update', $announcement), [
            'title' => 'Updated school holiday',
            'content' => 'The school will be closed on Tuesday.',
            'status' => '0',
            'publish_at' => '',
            'remove_media_ids' => [$attachment->id],
            'thumbnail_selection' => '',
        ])->assertRedirect(route('admin.announcements.show', $announcement));

        $announcement->refresh();
        $this->assertSame('Updated school holiday', $announcement->title);
        $this->assertFalse($announcement->status);
        $this->assertNull($announcement->publish_at);
        $this->assertNull($announcement->thumbnail);
        $this->assertDatabaseMissing('content_media', ['id' => $attachment->id]);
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
            'media_files' => [UploadedFile::fake()->create('not-an-image.txt', 10, 'text/plain')],
        ])->assertSessionHasErrors(['title', 'content', 'status', 'publish_at', 'media_files.0']);
    }

    public function test_thumbnail_must_be_an_image_owned_by_the_edited_announcement(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('announcements/one.jpg', 'image');
        Storage::disk('public')->put('announcements/two.jpg', 'image');
        Storage::disk('public')->put('announcements/video.mp4', 'video');
        $admin = $this->managementAccountWith(['announcements.update']);
        $target = Announcement::query()->create([
            'title' => 'Target announcement',
            'content' => 'Target content.',
            'status' => true,
        ]);
        $other = Announcement::query()->create([
            'title' => 'Other announcement',
            'content' => 'Other content.',
            'status' => true,
        ]);
        $otherImage = $other->media()->create([
            'kind' => 'image',
            'storage_path' => 'announcements/one.jpg',
            'mime_type' => 'image/jpeg',
            'file_size' => 5,
            'sort_order' => 0,
        ]);
        $targetVideo = $target->media()->create([
            'kind' => 'video',
            'storage_path' => 'announcements/video.mp4',
            'mime_type' => 'video/mp4',
            'file_size' => 5,
            'sort_order' => 0,
        ]);
        $this->actingAs($admin, 'management');

        foreach (['existing:'.$otherImage->id, 'existing:'.$targetVideo->id] as $selection) {
            $this->patch(route('admin.announcements.update', $target), [
                'title' => $target->title,
                'content' => $target->content,
                'status' => '1',
                'thumbnail_selection' => $selection,
            ])->assertSessionHasErrors('thumbnail_selection');
        }
    }

    public function test_removing_shared_media_does_not_delete_a_file_still_used_by_another_post(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('announcements/shared.jpg', 'shared image');
        $admin = $this->managementAccountWith(['announcements.update']);
        $first = Announcement::query()->create([
            'title' => 'First announcement',
            'content' => 'First content.',
            'thumbnail' => 'announcements/shared.jpg',
            'status' => true,
        ]);
        $second = Announcement::query()->create([
            'title' => 'Second announcement',
            'content' => 'Second content.',
            'thumbnail' => 'announcements/shared.jpg',
            'status' => true,
        ]);
        $attachment = $first->media()->create([
            'kind' => 'image',
            'storage_path' => 'announcements/shared.jpg',
            'mime_type' => 'image/jpeg',
            'file_size' => 12,
            'sort_order' => 0,
        ]);
        $second->media()->create([
            'kind' => 'image',
            'storage_path' => 'announcements/shared.jpg',
            'mime_type' => 'image/jpeg',
            'file_size' => 12,
            'sort_order' => 0,
        ]);
        $this->actingAs($admin, 'management');

        $this->patch(route('admin.announcements.update', $first), [
            'title' => $first->title,
            'content' => $first->content,
            'status' => '1',
            'remove_media_ids' => [$attachment->id],
            'thumbnail_selection' => '',
        ])->assertRedirect(route('admin.announcements.show', $first));

        Storage::disk('public')->assertExists('announcements/shared.jpg');
        $this->assertDatabaseHas('content_media', [
            'owner_id' => $second->id,
            'storage_path' => 'announcements/shared.jpg',
        ]);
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
