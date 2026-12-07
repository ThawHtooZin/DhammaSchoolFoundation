<?php

namespace App\Http\Resources;

use App\Support\YouTubeUrl;
use App\Models\ContentMedia;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ActivityResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $media = $this->whenLoaded('media', function ($media): array {
            if ($media->isNotEmpty()) {
                return $media->map(fn (ContentMedia $item): array => [
                    'id' => $item->id,
                    'kind' => $item->kind,
                    'url' => $item->url(),
                    'mime_type' => $item->mime_type,
                    'sort_order' => $item->sort_order,
                ])->all();
            }

            $legacyUrl = $this->mediaUrl();
            if ($legacyUrl && $this->type === 'image') {
                return [[
                    'id' => null,
                    'kind' => 'image',
                    'url' => $legacyUrl,
                    'mime_type' => null,
                    'sort_order' => 0,
                ]];
            }

            $youtubeUrl = is_string($this->file_url) ? YouTubeUrl::normalize($this->file_url) : null;

            return $youtubeUrl ? [[
                'id' => null,
                'kind' => 'video',
                'url' => $this->file_url,
                'mime_type' => null,
                'sort_order' => 0,
            ]] : [];
        });
        $isLegacyYoutube = $this->type === 'video'
            && is_string($this->file_url)
            && YouTubeUrl::normalize($this->file_url) !== null;
        $thumbnailUrl = $this->thumbnailUrl()
            ?? ($this->type === 'image' ? $this->mediaUrl() : null);

        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'media_type' => $this->type,
            'thumbnail_url' => $thumbnailUrl,
            'image_url' => $thumbnailUrl,
            'video_url' => $isLegacyYoutube ? $this->file_url : null,
            'youtube_embed_url' => $isLegacyYoutube
                ? YouTubeUrl::normalize($this->file_url)
                : null,
            'media' => $media,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
