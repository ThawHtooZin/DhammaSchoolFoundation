<?php

namespace Tests\Feature\Api\Media;

use App\Models\Grade;
use App\Models\SongTrack;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DhammaSongApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_dhamma_songs_are_listed_separately_from_grade_songs(): void
    {
        Storage::fake('public');
        $grade = Grade::query()->create(['name_en' => 'Grade 3', 'sort_order' => 0, 'is_active' => true]);
        Storage::disk('public')->put('songs/dhamma.mp3', 'audio');
        $dhamma = SongTrack::query()->create(['collection' => 'dhamma', 'grade_id' => null, 'title_en' => 'Dhamma song', 'youtube_url' => 'https://www.youtube.com/watch?v=aqz-KE-bpKQ', 'audio_path' => 'songs/dhamma.mp3', 'audio_mime_type' => 'audio/mpeg', 'audio_size' => 5, 'sort_order' => 0, 'is_published' => true]);
        SongTrack::query()->create(['collection' => 'grade', 'grade_id' => $grade->id, 'title_en' => 'Grade song', 'audio_path' => 'songs/grade.mp3', 'audio_mime_type' => 'audio/mpeg', 'audio_size' => 5, 'sort_order' => 0, 'is_published' => true]);

        $this->getJson('/api/media/dhamma-songs')->assertOk()->assertJsonCount(1, 'data')->assertJsonPath('data.0.id', $dhamma->id);
        $this->getJson('/api/media/grades/'.$grade->id.'/songs')->assertOk()->assertJsonCount(1, 'data')->assertJsonPath('data.0.title', 'Grade song');
    }
}
