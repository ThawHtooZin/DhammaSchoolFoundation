<?php

namespace Tests\Feature\Api\Media;

use App\Models\SchoolClass;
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
        $schoolClass = SchoolClass::query()->create(['name_en' => 'Grade 3', 'name_my' => '၃ တန်း', 'sort_order' => 0, 'is_active' => true]);
        Storage::disk('public')->put('songs/dhamma.mp3', 'audio');
        $dhamma = SongTrack::query()->create(['collection' => 'dhamma', 'school_class_id' => null, 'title_en' => 'Dhamma song', 'title_my' => 'ဓမ္မသီချင်း', 'audio_path' => 'songs/dhamma.mp3', 'audio_mime_type' => 'audio/mpeg', 'audio_size' => 5, 'sort_order' => 0, 'is_published' => true]);
        SongTrack::query()->create(['collection' => 'grade', 'school_class_id' => $schoolClass->id, 'title_en' => 'Grade song', 'title_my' => 'အတန်းသီချင်း', 'audio_path' => 'songs/grade.mp3', 'audio_mime_type' => 'audio/mpeg', 'audio_size' => 5, 'sort_order' => 0, 'is_published' => true]);

        $this->getJson('/api/media/dhamma-songs')->assertOk()->assertJsonCount(1, 'data')->assertJsonPath('data.0.id', $dhamma->id);
        $this->getJson('/api/media/song-grades/'.$schoolClass->id.'/songs')->assertJsonMissing(['title' => ['en' => 'Dhamma song', 'my' => 'ဓမ္မသီချင်း']]);
    }
}
