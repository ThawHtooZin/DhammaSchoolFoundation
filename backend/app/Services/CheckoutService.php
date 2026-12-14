<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CheckoutService
{
    public function __construct(private readonly OrderCreationService $orders) {}

    /**
     * @param  array{delivery_name: string, phone: string, address: string, township: string}  $delivery
     */
    public function checkout(User $user, array $delivery): Order
    {
        return DB::transaction(function () use ($user, $delivery): Order {
            /** @var Cart|null $cart */
            $cart = $user->cart()->lockForUpdate()->first();

            if (! $cart) {
                throw ValidationException::withMessages([
                    'cart' => 'Your cart is empty.',
                ]);
            }

            /** @var Collection<int, CartItem> $cartItems */
            $cartItems = $cart->cartItems()->lockForUpdate()->get();

            if ($cartItems->isEmpty()) {
                throw ValidationException::withMessages([
                    'cart' => 'Your cart is empty.',
                ]);
            }

            $cartItems->load('variant.item');
            $lines = $cartItems->map(fn ($line): array => [
                'item_id' => (int) $line->variant->item_id,
                'variant_id' => (int) $line->variant_id,
                'quantity' => (int) $line->quantity,
            ])->all();

            $order = $this->orders->create($user, $lines, $delivery);
            $cart->cartItems()->delete();

            return $order->load(['orderItems.item.categoryRecord', 'payments.paymentMethod']);
        });
    }
}
