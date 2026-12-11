<?php

namespace App\Http\Resources\Media;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MagazineIssueResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => ['en' => $this->title_en, 'my' => $this->title_my],
            'summary' => ['en' => $this->summary_en, 'my' => $this->summary_my],
            'publication_date' => $this->publication_date?->toDateString(),
            'sort_order' => $this->sort_order,
            'cover_url' => $this->cover_path
                ? route('api.media-files.show', ['mediaType' => 'cover', 'mediaId' => $this->id])
                : null,
            'preview_url' => route('api.media-files.show', ['mediaType' => 'magazine', 'mediaId' => $this->id]),
            'download_url' => route('api.media-files.show', ['mediaType' => 'magazine', 'mediaId' => $this->id, 'download' => 1]),
        ];
    }
}
