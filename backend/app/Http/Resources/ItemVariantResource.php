<?php

namespace App\Http\Resources;

use App\Services\ProductImageOptimizationService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ItemVariantResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $item = $this->item;
        $images = app(ProductImageOptimizationService::class);
        $buttonImages = [];
        foreach (($this->option_values ?? []) as $groupName => $valueName) {
            $path = data_get($item?->options, $groupName.'.'.$valueName.'.thumbnail_path');
            $path ??= $this->images->first()?->image_path;
            $buttonImages[$groupName] = $images->urlFor($path, 'thumbnail');
        }

        return [
            'id' => $this->id,
            'option_values' => $this->option_values ?: (object) [],
            'price' => (int) $this->price,
            'stock_quantity' => (int) $this->stock_quantity,
            'is_default' => (bool) $this->is_default,
            'is_active' => (bool) $this->is_active,
            'button_images' => $buttonImages,
            'images' => ItemImageResource::collection($this->images),
        ];
    }
}
