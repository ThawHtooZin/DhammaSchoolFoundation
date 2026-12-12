<?php

namespace Tests\Feature\Admin\Media;

use App\Models\Grade;
use App\Models\ManagementAccount;
use App\Models\SongTrack;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class GradeSongManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_manager_can_create_class_and_assign_audio_track(): void
    {
        Storage::fake('public');
        $account = $this->manager(['media-grades.create', 'media-grade-songs.create']);
        $this->actingAs($account, 'management');
        $this->post(route('admin.media.grades.store'), ['name_en' => 'Grade 4', 'sort_order' => 3, 'is_active' => '1'])->assertRedirect(route('admin.media.grades.index'));
        $grade = Grade::query()->firstOrFail();

        $this->post(route('admin.media.grade-songs.store'), [
            'grade_id' => $grade->id, 'title_en' => 'Morning chant',
            'description_en' => 'Opening song', 'sort_order' => 1,
            'is_published' => '1', 'audio' => UploadedFile::fake()->create('chant.mp3', 32, 'audio/mpeg'),
        ])->assertRedirect(route('admin.media.grade-songs.index'));

        $track = SongTrack::query()->firstOrFail();
        $this->assertSame('grade', $track->collection);
        $this->assertSame($grade->id, $track->grade_id);
        $this->assertTrue($track->is_published);
        Storage::disk('public')->assertExists($track->audio_path);
    }

    public function test_class_with_assigned_grade_songs_cannot_be_deleted(): void
    {
        $account = $this->manager(['media-grades.delete']);
        $this->actingAs($account, 'management');
        $grade = Grade::query()->create(['name_en' => 'Grade 5', 'sort_order' => 0, 'is_active' => true]);
        SongTrack::query()->create(['collection' => 'grade', 'grade_id' => $grade->id, 'title_en' => 'Song', 'audio_path' => 'media/songs/grade/song.mp3', 'audio_mime_type' => 'audio/mpeg', 'audio_size' => 8, 'sort_order' => 0, 'is_published' => false]);

        $this->delete(route('admin.media.grades.destroy', $grade))->assertSessionHasErrors('grade');
        $this->assertDatabaseHas('grades', ['id' => $grade->id]);
    }

    private function manager(array $permissions): ManagementAccount
    {
        $role = Role::findOrCreate('Grade Song Manager '.fake()->uuid(), 'management');
        $role->syncPermissions(array_map(fn (string $name) => Permission::findOrCreate($name, 'management'), $permissions));
        $account = ManagementAccount::create(['name' => 'Song Manager', 'email' => fake()->unique()->safeEmail(), 'password' => Hash::make('secret')]);
        $account->assignRole($role);

        return $account;
    }
}
