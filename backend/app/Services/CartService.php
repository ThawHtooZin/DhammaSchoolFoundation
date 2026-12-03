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

            if ($cartItem) {
                $cartItem->quantity += $quantity;
                $cartItem->save();
            } else {
                $cart->cartItems()->create([
                    'item_id' => $item->getKey(),
                    'quantity' => $quantity,
                ]);
            }

            return $this->loadCart($cart);
        });
    }

    public function updateQuantity(User $user, int $itemId, int $quantity): Cart
    {
        return DB::transaction(function () use ($user, $itemId, $quantity): Cart {
            $cart = $this->lockCartFor($user);
            /** @var CartItem $cartItem */
            $cartItem = $cart->cartItems()
                ->where('item_id', $itemId)
                ->lockForUpdate()
                ->firstOrFail();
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
