<?php

namespace Tests\Feature\Api\Media;

use App\Models\GalleryAlbum;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class GalleryApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_album_detail_and_photo_files_are_available_only_when_published(): void
    {
        Storage::fake('public');
        $published = GalleryAlbum::query()->create(['title_en' => 'Day at school', 'title_my' => 'ကျောင်းနေ့', 'sort_order' => 0, 'is_published' => true]);
        $path = 'gallery/day.jpg';
        Storage::disk('public')->put($path, 'image-bytes');
        $photo = $published->photos()->create(['storage_path' => $path, 'mime_type' => 'image/jpeg', 'file_size' => 11, 'sort_order' => 0]);
        $draft = GalleryAlbum::query()->create(['title_en' => 'Draft', 'title_my' => 'မူကြမ်း', 'sort_order' => 1, 'is_published' => false]);
        $draftPhoto = $draft->photos()->create(['storage_path' => 'gallery/draft.jpg', 'mime_type' => 'image/jpeg', 'file_size' => 5, 'sort_order' => 0]);
        Storage::disk('public')->put('gallery/draft.jpg', 'draft');

        $this->getJson('/api/media/albums')->assertOk()->assertJsonCount(1, 'data')->assertJsonPath('data.0.title.en', 'Day at school');
        $this->getJson('/api/media/albums/'.$published->id)->assertOk()->assertJsonPath('data.photos.0.id', $photo->id);
        $this->get('/api/media-files/photo/'.$photo->id)->assertOk()->assertHeader('Content-Type', 'image/jpeg');
        $this->getJson('/api/media/albums/'.$draft->id)->assertNotFound();
        $this->get('/api/media-files/photo/'.$draftPhoto->id)->assertNotFound();
    }
}
