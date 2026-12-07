<?php

namespace App\Http\Resources;

use App\Models\ContentMedia;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AnnouncementResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $thumbnailUrl = $this->thumbnailUrl();

        return [
            'id' => $this->id,
            'title' => $this->title,
            'content' => $this->content,
            'thumbnail_url' => $thumbnailUrl,
            'image_url' => $thumbnailUrl,
            'media' => $this->whenLoaded('media', fn ($media): array => $media->isNotEmpty()
                ? $media->map(fn (ContentMedia $item): array => [
                    'id' => $item->id,
                    'kind' => $item->kind,
                    'url' => $item->url(),
                    'mime_type' => $item->mime_type,
                    'sort_order' => $item->sort_order,
                ])->all()
                : ($thumbnailUrl ? [[
                    'id' => null,
                    'kind' => 'image',
                    'url' => $thumbnailUrl,
                    'mime_type' => null,
                    'sort_order' => 0,
                ]] : [])),
            'status' => $this->status,
            'publish_at' => $this->publish_at,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
