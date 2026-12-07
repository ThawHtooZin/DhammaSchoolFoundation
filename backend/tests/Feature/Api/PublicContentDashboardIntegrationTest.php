<?php

namespace Tests\Feature\Api;

use App\Models\Activity;
use App\Models\Announcement;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PublicContentDashboardIntegrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_managed_public_status_and_media_flow_into_public_api(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('announcements/published.jpg', 'image');
        Storage::disk('public')->put('activities/community.jpg', 'image');

        $announcement = Announcement::query()->create([
            'title' => 'Dashboard Announcement',
            'content' => 'Managed through the dashboard.',
            'thumbnail' => 'announcements/published.jpg',
            'status' => true,
            'publish_at' => '2026-12-05 10:00:00',
        ]);
        $announcement->media()->create([
            'kind' => 'image',
            'storage_path' => 'announcements/published.jpg',
            'mime_type' => 'image/jpeg',
            'file_size' => 5,
            'sort_order' => 0,
        ]);
        $hiddenAnnouncement = Announcement::query()->create([
            'title' => 'Hidden Dashboard Announcement',
            'content' => 'Hidden.',
            'status' => false,
        ]);
        $imageActivity = Activity::query()->create([
            'title' => 'Dashboard Image Activity',
            'description' => 'Image managed through the dashboard.',
            'type' => 'image',
            'file_url' => 'activities/community.jpg',
            'status' => true,
        ]);
        $videoActivity = Activity::query()->create([
            'title' => 'Dashboard Video Activity',
            'description' => 'Video managed through the dashboard.',
            'type' => 'video',
            'file_url' => 'https://www.youtube.com/watch?v=abcd1234',
            'status' => true,
        ]);

        $this->getJson('/api/announcements')
            ->assertOk()
            ->assertJsonFragment(['title' => 'Dashboard Announcement'])
            ->assertJsonMissing(['title' => 'Hidden Dashboard Announcement']);
        $this->getJson("/api/announcements/{$announcement->id}")->assertOk();
        $this->getJson("/api/announcements/{$hiddenAnnouncement->id}")->assertNotFound();

        $this->getJson('/api/activities')
            ->assertOk()
            ->assertJsonFragment(['title' => 'Dashboard Image Activity'])
            ->assertJsonFragment(['title' => 'Dashboard Video Activity']);
        $this->getJson("/api/activities/{$imageActivity->id}")
            ->assertOk()
            ->assertJsonPath('data.media_type', 'image');
        $this->getJson("/api/activities/{$videoActivity->id}")
            ->assertOk()
            ->assertJsonPath('data.youtube_embed_url', 'https://www.youtube.com/embed/abcd1234');

        $imageActivity->update(['status' => false]);
        $this->getJson("/api/activities/{$imageActivity->id}")->assertNotFound();
        $announcement->update(['status' => false]);
        $this->getJson("/api/announcements/{$announcement->id}")->assertNotFound();
    }
}
