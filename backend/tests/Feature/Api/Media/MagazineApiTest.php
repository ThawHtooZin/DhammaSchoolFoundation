<?php

namespace Tests\Feature\Api\Media;

use App\Models\MagazineIssue;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MagazineApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_magazine_file_urls_are_available_only_for_published_issues(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('media/magazines/published.pdf', "%PDF-1.4\ncontent");
        Storage::disk('public')->put('media/magazines/draft.pdf', "%PDF-1.4\ndraft");
        $published = MagazineIssue::query()->create([
            'title_en' => 'Published issue', 'title_my' => 'ထုတ်ဝေပြီး', 'publication_date' => '2026-01-01',
            'pdf_path' => 'media/magazines/published.pdf', 'pdf_size' => 18, 'sort_order' => 0, 'is_published' => true,
        ]);
        $draft = MagazineIssue::query()->create([
            'title_en' => 'Draft issue', 'title_my' => 'မူကြမ်း', 'publication_date' => '2026-02-01',
            'pdf_path' => 'media/magazines/draft.pdf', 'pdf_size' => 15, 'sort_order' => 1, 'is_published' => false,
        ]);

        $this->getJson('/api/media/magazines')->assertOk()->assertJsonCount(1, 'data')->assertJsonPath('data.0.title.my', 'ထုတ်ဝေပြီး');
        $this->get('/api/media-files/magazine/'.$published->id)->assertOk()->assertHeader('Content-Type', 'application/pdf');
        $this->get('/api/media-files/magazine/'.$published->id.'?download=1')->assertOk()->assertHeader('content-disposition', 'attachment; filename=published-issue.pdf');
        $this->get('/api/media-files/magazine/'.$draft->id)->assertNotFound();
    }
}
