<?php

namespace App\Http\Resources\Media;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MagazineJournalResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $mediaType = $this->is_journal ? 'journal' : 'magazine';

        return [
            'id' => $this->id,
            'title' => $this->title_en,
            'summary' => $this->summary_en,
            'publication_date' => $this->publication_date?->toDateString(),
            'sort_order' => $this->sort_order,
            'is_journal' => $this->is_journal,
            'cover_url' => $this->cover_path
                ? route('api.media-files.show', ['mediaType' => 'cover', 'mediaId' => $this->id])
                : null,
            'preview_url' => route('api.media-files.show', ['mediaType' => $mediaType, 'mediaId' => $this->id]),
            'download_url' => route('api.media-files.show', ['mediaType' => $mediaType, 'mediaId' => $this->id, 'download' => 1]),
        ];
    }
}
