<?php

namespace Tests\Feature\Api\Media;

use App\Models\Grade;
use App\Models\SongTrack;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class GradeSongApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_grade_songs_are_always_published_for_active_classes(): void
    {
        Storage::fake('public');
        $active = Grade::query()->create(['name_en' => 'Grade 1', 'sort_order' => 1, 'is_active' => true]);
        $inactive = Grade::query()->create(['name_en' => 'Grade 2', 'sort_order' => 2, 'is_active' => false]);
        Storage::disk('public')->put('songs/grade.mp3', 'grade audio');
        Storage::disk('public')->put('songs/dhamma.mp3', 'dhamma audio');
        $gradeSong = SongTrack::query()->create(['collection' => 'grade', 'grade_id' => $active->id, 'title_en' => 'Grade song', 'audio_path' => 'songs/grade.mp3', 'audio_mime_type' => 'audio/mpeg', 'audio_size' => 11, 'sort_order' => 0, 'is_published' => true]);
        $dhammaSong = SongTrack::query()->create(['collection' => 'dhamma', 'grade_id' => null, 'title_en' => 'Dhamma song', 'youtube_url' => 'https://www.youtube.com/watch?v=aqz-KE-bpKQ', 'audio_path' => 'songs/dhamma.mp3', 'audio_mime_type' => 'audio/mpeg', 'audio_size' => 12, 'sort_order' => 0, 'is_published' => true]);
        $gradeSongWithoutPublishFlag = SongTrack::query()->create(['collection' => 'grade', 'grade_id' => $active->id, 'title_en' => 'Second song', 'audio_path' => 'songs/draft.mp3', 'audio_mime_type' => 'audio/mpeg', 'audio_size' => 4, 'sort_order' => 1, 'is_published' => false]);
        $this->assertTrue($gradeSongWithoutPublishFlag->is_published);

        $this->getJson('/api/media/grades')->assertOk()->assertJsonCount(1, 'data')->assertJsonPath('data.0.name', 'Grade 1');
        $this->getJson('/api/media/grades/'.$active->id.'/songs')->assertOk()->assertJsonCount(2, 'data')->assertJsonPath('data.0.title', 'Grade song');
        $this->getJson('/api/media/dhamma-songs')->assertOk()->assertJsonCount(1, 'data')->assertJsonPath('data.0.id', $dhammaSong->id);
        $this->get('/api/media-files/song/'.$gradeSong->id.'/grade')->assertOk()->assertHeader('Content-Type', 'audio/mpeg');
        $this->withHeader('Range', 'bytes=0-3')->get('/api/media-files/song/'.$gradeSong->id.'/grade')->assertStatus(206)->assertHeader('Content-Range', 'bytes 0-3/11');
        $this->get('/api/media-files/song/'.$dhammaSong->id.'/grade')->assertNotFound();
        $inactiveTrack = SongTrack::query()->create(['collection' => 'grade', 'grade_id' => $inactive->id, 'title_en' => 'Hidden', 'audio_path' => 'songs/hidden.mp3', 'audio_mime_type' => 'audio/mpeg', 'audio_size' => 6, 'sort_order' => 0, 'is_published' => true]);
        $this->get('/api/media-files/song/'.$inactiveTrack->id.'/grade')->assertNotFound();
        $this->getJson('/api/media/grades/'.$inactive->id.'/songs')->assertNotFound();
    }
}
