<?php

namespace App\Services;

use App\Models\Item;
use App\Models\Order;
use Illuminate\Validation\ValidationException;

class InventoryService
{
    public function assertAvailable(Item $item, int $quantity, string $field): void
    {
        $available = $item->availableStock();

        if ($quantity < 1 || $quantity > $available) {
            throw ValidationException::withMessages([
                $field => $available > 0
                    ? "Only {$available} item(s) are currently available."
                    : 'This item is currently unavailable.',
            ]);
        }
    }

    public function consume(Item $item, int $quantity, string $field): void
    {
        $this->assertAvailable($item, $quantity, $field);
        $item->stock_quantity = $item->availableStock() - $quantity;
        $item->save();
    }

    public function restoreCancelledOrder(Order $order): void
    {
        $orderItems = $order->orderItems()
            ->orderBy('item_id')
            ->get(['item_id', 'quantity']);

        if ($orderItems->isEmpty()) {
            return;
        }

        $items = Item::query()
            ->whereIn('id', $orderItems->pluck('item_id')->unique())
            ->orderBy('id')
            ->lockForUpdate()
            ->get()
            ->keyBy('id');

        foreach ($orderItems as $orderItem) {
            /** @var Item|null $item */
            $item = $items->get($orderItem->item_id);
            if ($item) {
                $item->stock_quantity = $item->availableStock() + (int) $orderItem->quantity;
                $item->save();
            }
        }
    }
}
