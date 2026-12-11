<?php

namespace Tests\Feature\Admin\Media;

use App\Models\GalleryAlbum;
use App\Models\ManagementAccount;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class GalleryManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_manager_can_create_published_bilingual_album_with_ordered_images(): void
    {
        Storage::fake('public');
        $admin = $this->manager(['media-gallery.view', 'media-gallery.create']);
        $this->actingAs($admin, 'management');

        $response = $this->post(route('admin.media.gallery.store'), [
            'title_en' => 'School celebration', 'title_my' => 'ကျောင်းပွဲ',
            'description_en' => 'Community day', 'description_my' => 'အသိုင်းအဝိုင်းနေ့',
            'sort_order' => 2, 'is_published' => '1',
            'photos' => [UploadedFile::fake()->image('one.jpg'), UploadedFile::fake()->image('two.png')],
            'captions_en' => ['First photo', 'Second photo'],
            'captions_my' => ['ပထမပုံ', 'ဒုတိယပုံ'],
        ]);

        $album = GalleryAlbum::query()->firstOrFail();
        $response->assertRedirect(route('admin.media.gallery.show', $album));
        $this->assertTrue($album->is_published);
        $this->assertSame([0, 1], $album->photos()->orderBy('sort_order')->pluck('sort_order')->all());
        foreach ($album->photos as $photo) Storage::disk('public')->assertExists($photo->storage_path);
    }

    public function test_album_routes_require_the_matching_media_permission(): void
    {
        $admin = $this->manager(['media-magazines.view']);
        $this->actingAs($admin, 'management');

        $this->get(route('admin.media.gallery.index'))->assertForbidden();
        $this->post(route('admin.media.gallery.store'), [])->assertForbidden();
    }

    public function test_publishing_an_empty_album_is_rejected(): void
    {
        $admin = $this->manager(['media-gallery.create']);
        $this->actingAs($admin, 'management');

        $this->post(route('admin.media.gallery.store'), [
            'title_en' => 'Empty', 'title_my' => 'ဗလာ', 'sort_order' => 0, 'is_published' => '1',
        ])->assertSessionHasErrors('photos');
        $this->assertDatabaseCount('gallery_albums', 0);
    }

    private function manager(array $permissions): ManagementAccount
    {
        $role = Role::findOrCreate('Media Gallery '.fake()->uuid(), 'management');
        $role->syncPermissions(array_map(fn (string $name) => Permission::findOrCreate($name, 'management'), $permissions));
        $account = ManagementAccount::create(['name' => 'Media Manager', 'email' => fake()->unique()->safeEmail(), 'password' => Hash::make('secret')]);
        $account->assignRole($role);
        return $account;
    }
}
