<?php

namespace Tests\Feature\Api\Media;

use App\Models\SchoolClass;
use App\Models\SongTrack;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class GradeSongApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_song_collections_are_separate_and_public_files_require_published_tracks(): void
    {
        Storage::fake('public');
        $active = SchoolClass::query()->create(['name_en' => 'Grade 1', 'name_my' => '၁ တန်း', 'sort_order' => 1, 'is_active' => true]);
        $inactive = SchoolClass::query()->create(['name_en' => 'Grade 2', 'name_my' => '၂ တန်း', 'sort_order' => 2, 'is_active' => false]);
        Storage::disk('public')->put('songs/grade.mp3', 'grade audio');
        Storage::disk('public')->put('songs/dhamma.mp3', 'dhamma audio');
        $gradeSong = SongTrack::query()->create(['collection' => 'grade', 'school_class_id' => $active->id, 'title_en' => 'Grade song', 'title_my' => 'အတန်းသီချင်း', 'audio_path' => 'songs/grade.mp3', 'audio_mime_type' => 'audio/mpeg', 'audio_size' => 11, 'sort_order' => 0, 'is_published' => true]);
        $dhammaSong = SongTrack::query()->create(['collection' => 'dhamma', 'school_class_id' => null, 'title_en' => 'Dhamma song', 'title_my' => 'ဓမ္မသီချင်း', 'audio_path' => 'songs/dhamma.mp3', 'audio_mime_type' => 'audio/mpeg', 'audio_size' => 12, 'sort_order' => 0, 'is_published' => true]);
        SongTrack::query()->create(['collection' => 'grade', 'school_class_id' => $active->id, 'title_en' => 'Draft', 'title_my' => 'မူကြမ်း', 'audio_path' => 'songs/draft.mp3', 'audio_mime_type' => 'audio/mpeg', 'audio_size' => 4, 'sort_order' => 1, 'is_published' => false]);

        $this->getJson('/api/media/song-grades')->assertOk()->assertJsonCount(1, 'data')->assertJsonPath('data.0.name.my', '၁ တန်း');
        $this->getJson('/api/media/song-grades/'.$active->id.'/songs')->assertOk()->assertJsonCount(1, 'data')->assertJsonPath('data.0.title.en', 'Grade song');
        $this->getJson('/api/media/dhamma-songs')->assertOk()->assertJsonCount(1, 'data')->assertJsonPath('data.0.id', $dhammaSong->id);
        $this->get('/api/media-files/song/'.$gradeSong->id.'/grade')->assertOk()->assertHeader('Content-Type', 'audio/mpeg');
        $this->withHeader('Range', 'bytes=0-3')->get('/api/media-files/song/'.$gradeSong->id.'/grade')->assertStatus(206)->assertHeader('Content-Range', 'bytes 0-3/11');
        $this->get('/api/media-files/song/'.$dhammaSong->id.'/grade')->assertNotFound();
        $inactiveTrack = SongTrack::query()->create(['collection' => 'grade', 'school_class_id' => $inactive->id, 'title_en' => 'Hidden', 'title_my' => 'ဝှက်ထားသော', 'audio_path' => 'songs/hidden.mp3', 'audio_mime_type' => 'audio/mpeg', 'audio_size' => 6, 'sort_order' => 0, 'is_published' => true]);
        $this->get('/api/media-files/song/'.$inactiveTrack->id.'/grade')->assertNotFound();
        $this->getJson('/api/media/song-grades/'.$inactive->id.'/songs')->assertNotFound();
    }
}
