<?php

namespace App\Http\Resources\Media;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SongTrackResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $resource = [
            'id' => $this->id,
            'title' => $this->title_en,
            'description' => $this->description_en,
        ];

        if ($this->collection === 'dhamma') {
            $resource['youtube_url'] = $this->youtube_url;
        } else {
            $resource['audio_url'] = route('api.media-files.show', [
                'mediaType' => 'song',
                'mediaId' => $this->id,
                'variant' => $this->collection,
            ]);
        }

        return $resource;
    }
}
