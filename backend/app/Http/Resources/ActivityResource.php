<?php

namespace App\Http\Resources;

use App\Support\YouTubeUrl;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ActivityResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $isVideo = $this->type === 'video';

        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'media_type' => $this->type,
            'image_url' => $isVideo ? null : $this->mediaUrl(),
            'video_url' => $isVideo ? $this->file_url : null,
            'youtube_embed_url' => $isVideo && is_string($this->file_url)
                ? YouTubeUrl::normalize($this->file_url)
                : null,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
