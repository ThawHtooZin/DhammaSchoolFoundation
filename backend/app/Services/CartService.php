<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Item;
use App\Models\ItemVariant;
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
            $cart = $lockedUser->cart()->firstOrCreate([]);

            return $this->loadCart($cart);
        });
    }

    public function addItem(User $user, int $itemId, int $quantity, ?int $variantId = null): Cart
    {
        return DB::transaction(function () use ($user, $itemId, $quantity, $variantId): Cart {
            $cart = $this->lockCartFor($user);
            $variant = $variantId
                ? ItemVariant::query()->whereKey($variantId)->with('item')->lockForUpdate()->first()
                : Item::query()->whereKey($itemId)->where('is_active', true)->first()?->defaultVariant()->lockForUpdate()->first();
            $item = $variant?->item;

            if (! $item || ! $variant || ($itemId > 0 && (int) $item->id !== $itemId)) {
                throw ValidationException::withMessages(['variant_id' => 'The selected item variant is not available.']);
            }

            $cartItem = $cart->cartItems()->where('variant_id', $variant->id)->lockForUpdate()->first();
            $requestedQuantity = $quantity + (int) ($cartItem?->quantity ?? 0);
            $this->inventory->assertVariantAvailable($variant, $requestedQuantity, 'quantity');
            $cartItem ??= $cart->cartItems()->make(['variant_id' => $variant->id]);
            $cartItem->quantity = $requestedQuantity;
            $cartItem->save();

            return $this->loadCart($cart);
        });
    }

    public function updateQuantity(User $user, int $lineId, int $quantity): Cart
    {
        return DB::transaction(function () use ($user, $lineId, $quantity): Cart {
            $cart = $this->lockCartFor($user);
            $line = $cart->cartItems()->whereKey($lineId)->firstOrFail();
            if (! $line) {
                throw ValidationException::withMessages(['cart' => 'The selected cart line was not found.']);
            }
            $variant = $line->variant()->lockForUpdate()->firstOrFail();
            $this->inventory->assertVariantAvailable($variant, $quantity, 'quantity');
            $line->update(['quantity' => $quantity]);

            return $this->loadCart($cart);
        });
    }

    public function removeItem(User $user, int $lineId): Cart
    {
        return DB::transaction(function () use ($user, $lineId): Cart {
            $cart = $this->lockCartFor($user);
            $line = $cart->cartItems()->whereKey($lineId)->firstOrFail();
            $line->delete();

            return $this->loadCart($cart);
        });
    }

    public function updateVariantLine(User $user, int $lineId, int $variantId, int $quantity): Cart
    {
        return DB::transaction(function () use ($user, $lineId, $variantId, $quantity): Cart {
            $cart = $this->lockCartFor($user);
            $line = $cart->cartItems()->whereKey($lineId)->where('variant_id', $variantId)->firstOrFail();
            $variant = $line->variant()->lockForUpdate()->firstOrFail();
            $this->inventory->assertVariantAvailable($variant, $quantity, 'quantity');
            $line->update(['quantity' => $quantity]);

            return $this->loadCart($cart);
        });
    }

    public function removeVariantLine(User $user, int $lineId, int $variantId): Cart
    {
        return DB::transaction(function () use ($user, $lineId, $variantId): Cart {
            $cart = $this->lockCartFor($user);
            $cart->cartItems()->whereKey($lineId)->where('variant_id', $variantId)->firstOrFail()->delete();

            return $this->loadCart($cart);
        });
    }

    public function updateLegacyItemQuantity(User $user, int $itemId, int $quantity): Cart
    {
        $cart = $this->getForUser($user);
        $line = $cart->cartItems()->whereHas('variant', fn ($query) => $query->where('item_id', $itemId)->where('is_default', true))->firstOrFail();

        return $this->updateQuantity($user, $line->id, $quantity);
    }

    public function removeLegacyItem(User $user, int $itemId): Cart
    {
        $cart = $this->getForUser($user);
        $line = $cart->cartItems()->whereHas('variant', fn ($query) => $query->where('item_id', $itemId)->where('is_default', true))->firstOrFail();

        return $this->removeItem($user, $line->id);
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
        $cart = $lockedUser->cart()->firstOrCreate([]);

        return Cart::query()->lockForUpdate()->findOrFail($cart->getKey());
    }

    private function loadCart(Cart $cart): Cart
    {
        return $cart->load([
            'cartItems.variant.item' => fn ($query) => $query->withTrashed()->with('categoryRecord'),
            'cartItems.variant.images',
        ]);
    }
}
