<?php

namespace App\Http\Resources;

use App\Services\ProductImageOptimizationService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ItemImageResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $urls = app(ProductImageOptimizationService::class)->urls($this->image_path);

        return [
            'id' => $this->id,
            'image_url' => $urls['display_url'],
            'thumbnail_url' => $urls['thumbnail_url'],
            'zoom_url' => $urls['zoom_url'],
            'alt_text' => $this->alt_text,
        ];
    }
}
