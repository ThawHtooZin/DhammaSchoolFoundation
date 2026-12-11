<?php

namespace App\Http\Resources\Media;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SongTrackResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => ['en' => $this->title_en, 'my' => $this->title_my],
            'description' => ['en' => $this->description_en, 'my' => $this->description_my],
            'sort_order' => $this->sort_order,
            'audio_url' => route('api.media-files.show', [
                'mediaType' => 'song',
                'mediaId' => $this->id,
                'variant' => $this->collection,
            ]),
        ];
    }
}
