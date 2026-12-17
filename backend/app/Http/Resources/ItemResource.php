<?php

namespace App\Http\Resources;

use App\Services\ProductImageOptimizationService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $images = app(ProductImageOptimizationService::class);
        $urls = $images->urls($this->image);

        return [
            'id' => $this->id,
            'name' => $this->name,
            'category' => $this->category,
            'category_id' => $this->category_id,
            'category_name_mm' => $this->category_name_mm,
            'options' => (collect($this->options ?? [])->map(function (array $values) use ($images): array {
                return collect($values)->map(function (array $value) use ($images): array {
                    $path = $value['thumbnail_path'] ?? null;

                    return ['thumbnail_url' => $images->urlFor($path, 'thumbnail')];
                })->all();
            })->all() ?: (object) []),
            'variants' => ItemVariantResource::collection($this->whenLoaded('variants')),
            'description' => null,
            'price' => $this->price,
            'image_url' => $this->imageUrl(),
            'thumbnail_url' => $urls['thumbnail_url'],
            'zoom_url' => $urls['zoom_url'],
            'is_active' => $this->is_active,
            'max_stock' => $this->availableStock(),
        ];
    }
}
