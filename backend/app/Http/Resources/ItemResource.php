<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class ItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'category' => $this->category,
            'category_id' => $this->category_id,
            'category_name_mm' => $this->category_name_mm,
            'options' => (collect($this->options ?? [])->map(function (array $values): array {
                return collect($values)->map(function (array $value): array {
                    $path = $value['thumbnail_path'] ?? null;

                    return ['thumbnail_url' => $path ? url(Storage::disk('public')->url($path)) : null];
                })->all();
            })->all() ?: (object) []),
            'variants' => ItemVariantResource::collection($this->whenLoaded('variants')),
            'description' => null,
            'price' => $this->price,
            'image_url' => $this->imageUrl(),
            'is_active' => $this->is_active,
            'max_stock' => $this->availableStock(),
        ];
    }
}
