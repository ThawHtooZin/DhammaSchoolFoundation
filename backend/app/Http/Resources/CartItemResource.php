<?php

namespace App\Http\Resources;

use App\Models\CartItem;
use App\Models\Item;
use App\Services\ProductImageOptimizationService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class CartItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        /** @var CartItem $cartItem */
        $cartItem = $this->resource;
        /** @var Item $item */
        $variant = $cartItem->getRelation('variant');
        $item = $variant->getRelation('item');
        $quantity = (int) $cartItem->getAttribute('quantity');
        $price = (int) $variant->getAttribute('price');
        $imagePath = $variant->images->first()?->image_path;

        return [
            'cart_item_id' => $cartItem->getKey(),
            'item_id' => $item->getKey(),
            'variant_id' => $variant->getKey(),
            'option_values' => $variant->option_values ?: (object) [],
            'name' => $item->getAttribute('name'),
            'category' => $item->getAttribute('category'),
            'category_name_mm' => $item->category_name_mm,
            'image_url' => $imagePath && Storage::disk('public')->exists($imagePath)
                ? app(ProductImageOptimizationService::class)->urlFor($imagePath, 'thumbnail')
                : asset('images/item-placeholder.svg'),
            'is_active' => (bool) $item->getAttribute('is_active') && ($item->categoryRecord?->is_active ?? true) && ! $item->trashed() && (bool) $variant->is_active,
            'max_stock' => max(0, (int) $variant->stock_quantity),
            'unit_price' => $price,
            'quantity' => $quantity,
            'subtotal' => $price * $quantity,
        ];
    }
}
