<?php

namespace App\Http\Resources;

use App\Models\CartItem;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CartItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        /** @var CartItem $cartItem */
        $cartItem = $this->resource;
        /** @var Item $item */
        $item = $cartItem->getRelation('item');
        $quantity = (int) $cartItem->getAttribute('quantity');
        $price = (int) $item->getAttribute('price');

        return [
            'item_id' => $cartItem->getAttribute('item_id'),
            'name' => $item->getAttribute('name'),
            'category' => $item->getAttribute('category'),
            'image_url' => $item->imageUrl(),
            'is_active' => $item->getAttribute('is_active'),
            'max_stock' => $item->availableStock(),
            'unit_price' => $price,
            'quantity' => $quantity,
            'subtotal' => $price * $quantity,
        ];
    }
}
