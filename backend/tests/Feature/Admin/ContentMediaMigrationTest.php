<?php

namespace Tests\Feature\Admin;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ContentMediaMigrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_migration_backfills_legacy_images_and_supported_youtube_urls_without_copying_files(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('announcements/legacy.jpg', 'legacy announcement image');
        Storage::disk('public')->put('activities/legacy.jpg', 'legacy activity image');

        $migration = require database_path('migrations/2026_12_06_140000_add_announcement_activity_media.php');
        $migration->down();

        $timestamp = now();
        DB::table('announcements')->insert([
            [
                'id' => 101,
                'title' => 'Legacy announcement',
                'content' => 'Existing image.',
                'image' => 'announcements/legacy.jpg',
                'status' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            [
                'id' => 102,
                'title' => 'Missing image announcement',
                'content' => 'The stored file is missing.',
                'image' => 'announcements/missing.jpg',
                'status' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            [
                'id' => 103,
                'title' => 'Text announcement',
                'content' => 'No media.',
                'image' => null,
                'status' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
        ]);
        DB::table('activities')->insert([
            [
                'id' => 201,
                'title' => 'Legacy image activity',
                'description' => null,
                'file_url' => 'activities/legacy.jpg',
                'type' => 'image',
                'status' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            [
                'id' => 202,
                'title' => 'Legacy YouTube activity',
                'description' => null,
                'file_url' => 'https://youtu.be/abcd1234',
                'type' => 'video',
                'status' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            [
                'id' => 203,
                'title' => 'Activity without media',
                'description' => null,
                'file_url' => null,
                'type' => 'image',
                'status' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
        ]);

        $migration->up();

        $this->assertTrue(Schema::hasColumn('announcements', 'thumbnail'));
        $this->assertFalse(Schema::hasColumn('announcements', 'image'));
        $this->assertSame(
            'announcements/legacy.jpg',
            DB::table('announcements')->where('id', 101)->value('thumbnail'),
        );
        $this->assertSame(
            'activities/legacy.jpg',
            DB::table('activities')->where('id', 201)->value('thumbnail'),
        );
        $this->assertDatabaseCount('content_media', 4);
        $this->assertDatabaseHas('content_media', [
            'owner_type' => 'App\\Models\\Announcement',
            'owner_id' => 101,
            'kind' => 'image',
            'storage_path' => 'announcements/legacy.jpg',
            'sort_order' => 0,
        ]);
        $this->assertDatabaseHas('content_media', [
            'owner_type' => 'App\\Models\\Activity',
            'owner_id' => 202,
            'kind' => 'video',
            'external_url' => 'https://youtu.be/abcd1234',
            'storage_path' => null,
        ]);
        $missing = DB::table('content_media')
            ->where('owner_type', 'App\\Models\\Announcement')
            ->where('owner_id', 102)
            ->first();
        $this->assertNull($missing->file_size);
        Storage::disk('public')->assertExists('announcements/legacy.jpg');
        Storage::disk('public')->assertExists('activities/legacy.jpg');
        Storage::disk('public')->assertMissing('announcements/missing.jpg');
    }
}
