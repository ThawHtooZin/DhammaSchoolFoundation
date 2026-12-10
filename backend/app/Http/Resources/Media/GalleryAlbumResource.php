<?php

namespace App\Http\Resources\Media;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GalleryAlbumResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $cover = $this->whenLoaded('photos') ? $this->photos->first() : null;

        return [
            'id' => $this->id,
            'title' => ['en' => $this->title_en, 'my' => $this->title_my],
            'description' => ['en' => $this->description_en, 'my' => $this->description_my],
            'sort_order' => $this->sort_order,
            'photo_count' => $this->photos_count ?? $this->photos()->count(),
            'cover_url' => $cover ? route('api.media-files.show', ['mediaType' => 'photo', 'mediaId' => $cover->id]) : null,
            'photos' => GalleryPhotoResource::collection($this->whenLoaded('photos')),
        ];
    }
}
