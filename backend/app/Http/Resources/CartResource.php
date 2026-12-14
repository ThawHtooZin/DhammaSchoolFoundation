<?php

namespace App\Http\Resources;

use App\Models\Cart;
use App\Models\CartItem;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CartResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        /** @var Cart $cart */
        $cart = $this->resource;
        /** @var Collection<int, CartItem> $items */
        $items = $cart->getRelation('cartItems');

        return [
            'id' => $cart->getKey(),
            'items' => CartItemResource::collection($items),
            'subtotal' => $items->sum(function (CartItem $cartItem): int {
                $variant = $cartItem->getRelation('variant');

                return (int) $variant->getAttribute('price')
                    * (int) $cartItem->getAttribute('quantity');
            }),
        ];
    }
}
