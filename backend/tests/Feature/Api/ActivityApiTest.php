<?php

namespace Tests\Feature\Api;

use App\Models\Activity;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ActivityApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_activity_api_filters_status_and_normalizes_supported_youtube_urls(): void
    {
        $activeVideo = Activity::query()->create([
            'title' => 'Community Video',
            'description' => 'Watch the activity.',
            'type' => 'video',
            'file_url' => 'https://youtu.be/abcd1234',
            'status' => true,
        ]);
        Activity::query()->create([
            'title' => 'Inactive Activity',
            'type' => 'video',
            'file_url' => 'https://youtu.be/efgh5678',
            'status' => false,
        ]);

        $this->getJson('/api/activities')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonMissing(['title' => 'Inactive Activity'])
            ->assertJsonStructure([
                'data' => [[
                    'id', 'title', 'description', 'media_type', 'image_url',
                    'thumbnail_url', 'video_url', 'youtube_embed_url', 'created_at', 'updated_at',
                ]],
                'links', 'meta',
            ]);

        $this->getJson("/api/activities/{$activeVideo->id}")
            ->assertOk()
            ->assertJsonPath('data.media_type', 'video')
            ->assertJsonPath('data.youtube_embed_url', 'https://www.youtube.com/embed/abcd1234')
            ->assertJsonPath('data.media.0.kind', 'video')
            ->assertJsonPath('data.media.0.url', 'https://youtu.be/abcd1234');

        $inactive = Activity::query()->where('status', false)->firstOrFail();
        $this->getJson("/api/activities/{$inactive->id}")->assertNotFound();
    }

    public function test_activity_api_handles_image_media_and_safe_video_fallback(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('activities/community.jpg', 'image');

        $image = Activity::query()->create([
            'title' => 'Community Image',
            'type' => 'image',
            'file_url' => 'activities/community.jpg',
            'thumbnail' => 'activities/community.jpg',
            'status' => true,
        ]);
        $image->media()->create([
            'kind' => 'image',
            'storage_path' => 'activities/community.jpg',
            'mime_type' => 'image/jpeg',
            'file_size' => 5,
            'sort_order' => 0,
        ]);
        $invalidVideo = Activity::query()->create([
            'title' => 'Invalid Video',
            'type' => 'video',
            'file_url' => 'https://evil.example/video',
            'status' => true,
        ]);

        $this->getJson("/api/activities/{$image->id}")
            ->assertOk()
            ->assertJsonPath('data.media_type', 'image')
            ->assertJsonPath('data.image_url', url('/storage/activities/community.jpg'))
            ->assertJsonPath('data.thumbnail_url', url('/storage/activities/community.jpg'))
            ->assertJsonPath('data.media.0.url', url('/storage/activities/community.jpg'))
            ->assertJsonPath('data.video_url', null)
            ->assertJsonPath('data.youtube_embed_url', null);

        $this->getJson("/api/activities/{$invalidVideo->id}")
            ->assertOk()
            ->assertJsonPath('data.media', [])
            ->assertJsonPath('data.thumbnail_url', null)
            ->assertJsonPath('data.youtube_embed_url', null);
    }

    public function test_activity_api_supports_pagination_search_and_validation(): void
    {
        Activity::query()->create([
            'title' => 'Clean-up Day',
            'type' => 'image',
            'status' => true,
        ]);

        $this->getJson('/api/activities?search=Clean&per_page=10')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('meta.per_page', 10);

        $this->getJson('/api/activities?per_page=0')->assertUnprocessable();
        $this->getJson('/api/activities?search='.str_repeat('a', 256))->assertUnprocessable();
    }
}
