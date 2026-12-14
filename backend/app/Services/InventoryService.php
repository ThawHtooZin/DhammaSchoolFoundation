<?php

namespace App\Services;

use App\Models\Item;
use App\Models\ItemVariant;
use App\Models\Order;
use Illuminate\Validation\ValidationException;

class InventoryService
{
    public function assertVariantAvailable(ItemVariant $variant, int $quantity, string $field): void
    {
        $available = max(0, (int) $variant->stock_quantity);
        if (! $variant->is_active || ! $variant->item?->is_active || ! ($variant->item?->categoryRecord?->is_active ?? true) || $quantity < 1 || $quantity > $available) {
            throw ValidationException::withMessages([
                $field => $available > 0
                    ? "Only {$available} item(s) are currently available."
                    : 'This item is currently unavailable.',
            ]);
        }
    }

    public function consumeVariant(ItemVariant $variant, int $quantity, string $field): void
    {
        $this->assertVariantAvailable($variant, $quantity, $field);
        $variant->stock_quantity = max(0, (int) $variant->stock_quantity) - $quantity;
        $variant->save();
    }

    public function restoreCancelledOrder(Order $order): void
    {
        $orderItems = $order->orderItems()
            ->orderBy('variant_id')
            ->get(['variant_id', 'item_id', 'quantity']);

        if ($orderItems->isEmpty()) {
            return;
        }

        $variants = ItemVariant::query()
            ->whereIn('id', $orderItems->pluck('variant_id')->filter()->unique())
            ->orderBy('id')
            ->lockForUpdate()
            ->get()
            ->keyBy('id');

        foreach ($orderItems as $orderItem) {
            $variant = $variants->get($orderItem->variant_id);
            if ($variant) {
                $variant->stock_quantity = (int) $variant->stock_quantity + (int) $orderItem->quantity;
                $variant->save();

                continue;
            }
            $item = Item::query()->with('defaultVariant')->find($orderItem->item_id);
            if ($item?->defaultVariant) {
                $item->defaultVariant->stock_quantity += (int) $orderItem->quantity;
                $item->defaultVariant->save();
            }
        }
    }
}
