<?php

namespace Tests\Feature\Admin;

use App\Models\Activity;
use App\Models\ManagementAccount;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ActivityManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_management_account_can_create_and_manage_image_and_video_activities(): void
    {
        Storage::fake('public');
        $admin = $this->managementAccountWith([
            'activities.view',
            'activities.create',
            'activities.update',
            'activities.activate',
            'activities.delete',
        ]);
        $this->actingAs($admin, 'management');

        $this->get(route('admin.activities.index'))->assertOk();
        $this->get(route('admin.activities.create'))->assertOk();
        $this->post(route('admin.activities.store'), [
            'title' => 'Community clean-up',
            'description' => 'Volunteers cleaned the school grounds.',
            'type' => 'image',
            'media_files' => [
                UploadedFile::fake()->image('clean-up.jpg'),
                UploadedFile::fake()->create('clean-up.mp4', 2, 'video/mp4'),
            ],
            'media_order' => ['upload:0' => 0, 'upload:1' => 1],
            'thumbnail_selection' => 'upload:0',
        ])->assertRedirect();

        $activity = Activity::query()->where('title', 'Community clean-up')->firstOrFail();
        $this->assertSame('image', $activity->type);
        $this->assertTrue($activity->status);
        Storage::disk('public')->assertExists($activity->file_url);
        $this->assertCount(2, $activity->media);
        $this->assertSame($activity->media[0]->storage_path, $activity->thumbnail);
        $imagePath = $activity->media[0]->storage_path;
        $videoPath = $activity->media[1]->storage_path;

        $this->get(route('admin.activities.show', $activity))
            ->assertOk()
            ->assertSee('Volunteers cleaned the school grounds.');
        $this->get(route('admin.activities.edit', $activity))->assertOk();

        $videoUrl = 'https://youtu.be/abcd1234';
        $this->patch(route('admin.activities.update', $activity), [
            'title' => 'Community clean-up video',
            'description' => '',
            'type' => 'video',
            'file_url' => $videoUrl,
            'remove_media_ids' => $activity->media->pluck('id')->all(),
            'thumbnail_selection' => '',
        ])->assertRedirect(route('admin.activities.show', $activity));

        $activity->refresh();
        $this->assertSame('video', $activity->type);
        $this->assertSame($videoUrl, $activity->file_url);
        $this->assertNull($activity->description);
        $this->assertNull($activity->thumbnail);
        $this->assertCount(1, $activity->media);
        Storage::disk('public')->assertMissing($imagePath);
        Storage::disk('public')->assertMissing($videoPath);
        $this->get(route('admin.activities.show', $activity))
            ->assertOk()
            ->assertSee($videoUrl);

        $this->post(route('admin.activities.activation', $activity), ['status' => false])
            ->assertRedirect(route('admin.activities.show', $activity));
        $this->assertFalse($activity->fresh()->status);

        $this->delete(route('admin.activities.destroy', $activity))
            ->assertRedirect(route('admin.activities.index'));
        $this->assertDatabaseMissing('activities', ['id' => $activity->id]);
    }

    public function test_activity_actions_require_their_module_permissions(): void
    {
        $admin = $this->managementAccountWith(['activities.view']);
        $activity = Activity::query()->create([
            'title' => 'Existing activity',
            'type' => 'video',
            'file_url' => 'https://youtu.be/abcd1234',
            'status' => true,
        ]);
        $this->actingAs($admin, 'management');

        $this->get(route('admin.activities.index'))
            ->assertOk()
            ->assertDontSee('Add activity');
        $this->get(route('admin.activities.show', $activity))->assertOk();
        $this->get(route('admin.activities.create'))->assertForbidden();
        $this->get(route('admin.activities.edit', $activity))->assertForbidden();
        $this->patch(route('admin.activities.update', $activity), [
            'title' => 'Changed activity',
            'type' => 'video',
        ])->assertForbidden();
        $this->post(route('admin.activities.activation', $activity), ['status' => false])->assertForbidden();
        $this->delete(route('admin.activities.destroy', $activity))->assertForbidden();
    }

    public function test_activity_media_matches_the_selected_type(): void
    {
        Storage::fake('public');
        $admin = $this->managementAccountWith(['activities.create']);
        $this->actingAs($admin, 'management');

        $this->post(route('admin.activities.store'), [
            'title' => 'Invalid image upload',
            'type' => 'image',
            'media_files' => [UploadedFile::fake()->create('not-an-image.txt', 10, 'text/plain')],
        ])->assertSessionHasErrors('media_files.0');

        $this->post(route('admin.activities.store'), [
            'title' => 'Invalid video URL',
            'type' => 'video',
            'file_url' => 'not-a-url',
        ])->assertSessionHasErrors('file_url');

        $this->assertDatabaseCount('activities', 0);
    }

    /**
     * @param  list<string>  $permissions
     */
    private function managementAccountWith(array $permissions): ManagementAccount
    {
        $role = Role::findOrCreate('Activity Manager '.fake()->uuid(), 'management');
        $role->syncPermissions(array_map(
            fn (string $name) => Permission::findOrCreate($name, 'management'),
            $permissions,
        ));
        $admin = ManagementAccount::create([
            'name' => 'Activity Manager',
            'email' => fake()->unique()->safeEmail(),
            'password' => Hash::make('correct-horse-battery'),
        ]);
        $admin->assignRole($role);

        return $admin;
    }
}
