<?php

namespace Tests\Feature\Admin\Media;

use App\Models\ManagementAccount;
use App\Models\SongTrack;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class DhammaSongManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_dhamma_song_is_created_without_a_class_assignment(): void
    {
        Storage::fake('public');
        $role = Role::findOrCreate('Dhamma Song Manager '.fake()->uuid(), 'management');
        $role->syncPermissions(array_map(fn (string $name) => Permission::findOrCreate($name, 'management'), ['media-dhamma-songs.create', 'media-dhamma-songs.view']));
        $account = ManagementAccount::create(['name' => 'Dhamma Manager', 'email' => fake()->unique()->safeEmail(), 'password' => Hash::make('secret')]);
        $account->assignRole($role);
        $this->actingAs($account, 'management');

        $this->post(route('admin.media.dhamma-songs.store'), [
            'title_en' => 'Peaceful mind', 'title_my' => 'ငြိမ်းချမ်းသောစိတ်', 'sort_order' => 0,
            'is_published' => '1', 'audio' => UploadedFile::fake()->create('peace.mp3', 25, 'audio/mpeg'),
        ])->assertRedirect(route('admin.media.dhamma-songs.index'));

        $track = SongTrack::query()->firstOrFail();
        $this->assertSame('dhamma', $track->collection);
        $this->assertNull($track->school_class_id);
        $this->assertTrue($track->is_published);
    }
}
