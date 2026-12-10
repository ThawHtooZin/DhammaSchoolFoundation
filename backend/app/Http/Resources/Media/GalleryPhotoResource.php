<?php

namespace App\Http\Resources\Media;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GalleryPhotoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'caption' => ['en' => $this->caption_en, 'my' => $this->caption_my],
            'sort_order' => $this->sort_order,
            'url' => route('api.media-files.show', ['mediaType' => 'photo', 'mediaId' => $this->id]),
        ];
    }
}
