<?php

namespace Tests\Feature\Api;

use App\Models\Announcement;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AnnouncementApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_announcement_api_returns_visible_records_and_hides_hidden_records(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('announcements/public.jpg', 'image');

        $visible = Announcement::query()->create([
            'title' => 'Published School News',
            'content' => 'Full public content.',
            'image' => 'announcements/public.jpg',
            'status' => true,
            'publish_at' => '2026-12-05 10:00:00',
        ]);
        Announcement::query()->create([
            'title' => 'Hidden School News',
            'content' => 'Private content.',
            'status' => false,
        ]);

        $this->getJson('/api/announcements')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonFragment(['title' => 'Published School News'])
            ->assertJsonMissing(['title' => 'Hidden School News'])
            ->assertJsonStructure([
                'data' => [[
                    'id', 'title', 'content', 'image_url', 'status',
                    'publish_at', 'created_at', 'updated_at',
                ]],
                'links', 'meta',
            ]);

        $this->getJson("/api/announcements/{$visible->id}")
            ->assertOk()
            ->assertJsonPath('data.id', $visible->id)
            ->assertJsonPath('data.image_url', url('/storage/announcements/public.jpg'));

        $hidden = Announcement::query()->where('status', false)->firstOrFail();
        $this->getJson("/api/announcements/{$hidden->id}")->assertNotFound();
    }

    public function test_announcement_api_supports_search_and_pagination_and_rejects_invalid_query(): void
    {
        Announcement::query()->create([
            'title' => 'Holiday Notice',
            'content' => 'Closed tomorrow.',
            'status' => true,
        ]);

        $this->getJson('/api/announcements?search=Holiday&per_page=10')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('meta.per_page', 10);

        $this->getJson('/api/announcements?per_page=51')
            ->assertUnprocessable()
            ->assertJsonValidationErrors('per_page');

        $this->getJson('/api/announcements?search='.str_repeat('a', 256))
            ->assertUnprocessable()
            ->assertJsonValidationErrors('search');
    }

    public function test_announcement_missing_image_returns_null(): void
    {
        $announcement = Announcement::query()->create([
            'title' => 'No Media',
            'content' => 'Text only.',
            'image' => 'announcements/missing.jpg',
            'status' => true,
        ]);

        $this->getJson("/api/announcements/{$announcement->id}")
            ->assertOk()
            ->assertJsonPath('data.image_url', null);
    }
}
