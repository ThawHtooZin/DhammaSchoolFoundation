<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Item;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CartService
{
    public function __construct(private readonly InventoryService $inventory) {}

    public function getForUser(User $user): Cart
    {
        return DB::transaction(function () use ($user): Cart {
            $lockedUser = User::query()->lockForUpdate()->findOrFail($user->getKey());
            /** @var Cart $cart */
            $cart = $lockedUser->cart()->firstOrCreate([]);

            return $this->loadCart($cart);
        });
    }

    public function addItem(User $user, int $itemId, int $quantity): Cart
    {
        return DB::transaction(function () use ($user, $itemId, $quantity): Cart {
            $cart = $this->lockCartFor($user);
            $item = Item::query()
                ->whereKey($itemId)
                ->where('is_active', true)
                ->lockForUpdate()
                ->first();

            if (! $item) {
                throw ValidationException::withMessages([
                    'item_id' => 'The selected item is not available.',
                ]);
            }

            /** @var CartItem|null $cartItem */
            $cartItem = $cart->cartItems()
                ->where('item_id', $item->getKey())
                ->lockForUpdate()
                ->first();

            $requestedQuantity = $quantity + (int) ($cartItem?->quantity ?? 0);
            $this->inventory->assertAvailable($item, $requestedQuantity, 'quantity');

            if ($cartItem === null) {
                $cartItem = $cart->cartItems()->make([
                    'item_id' => $item->getKey(),
                ]);
            }
            $cartItem->quantity = $requestedQuantity;
            $cartItem->save();

            return $this->loadCart($cart);
        });
    }

    public function updateQuantity(User $user, int $itemId, int $quantity): Cart
    {
        return DB::transaction(function () use ($user, $itemId, $quantity): Cart {
            $cart = $this->lockCartFor($user);
            $item = Item::query()->whereKey($itemId)->lockForUpdate()->first();
            if (! $item || ! $item->is_active) {
                throw ValidationException::withMessages([
                    'item_id' => 'The selected item is not available.',
                ]);
            }

            /** @var CartItem $cartItem */
            $cartItem = $cart->cartItems()
                ->where('item_id', $itemId)
                ->lockForUpdate()
                ->firstOrFail();
            $this->inventory->assertAvailable($item, $quantity, 'quantity');
            $cartItem->quantity = $quantity;
            $cartItem->save();

            return $this->loadCart($cart);
        });
    }

    public function removeItem(User $user, int $itemId): Cart
    {
        return DB::transaction(function () use ($user, $itemId): Cart {
            $cart = $this->lockCartFor($user);
            /** @var CartItem $cartItem */
            $cartItem = $cart->cartItems()->where('item_id', $itemId)->lockForUpdate()->firstOrFail();
            $cartItem->delete();

            return $this->loadCart($cart);
        });
    }

    public function clear(User $user): Cart
    {
        return DB::transaction(function () use ($user): Cart {
            $cart = $this->lockCartFor($user);
            $cart->cartItems()->delete();

            return $this->loadCart($cart);
        });
    }

    private function lockCartFor(User $user): Cart
    {
        $lockedUser = User::query()->lockForUpdate()->findOrFail($user->getKey());
        /** @var Cart $cart */
        $cart = $lockedUser->cart()->firstOrCreate([]);

        return Cart::query()->lockForUpdate()->findOrFail($cart->getKey());
    }

    private function loadCart(Cart $cart): Cart
    {
        return $cart->load(['cartItems.item']);
    }
}
