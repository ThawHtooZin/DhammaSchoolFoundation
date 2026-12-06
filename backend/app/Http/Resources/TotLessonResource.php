<?php

namespace App\Http\Resources;

use App\Support\YouTubeUrl;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TotLessonResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'lesson_number' => $this->lesson_number,
            'title' => $this->title,
            'description' => $this->description,
            'media_type' => $this->media_type,
            'video_url' => $this->media_type === 'video_upload' ? $this->videoUrl() : null,
            'youtube_embed_url' => $this->media_type === 'youtube' && is_string($this->youtube_url)
                ? YouTubeUrl::normalize($this->youtube_url)
                : null,
            'duration_seconds' => $this->duration_seconds,
            'sort_order' => $this->sort_order,
            'is_published' => $this->is_published,
        ];
    }
}
