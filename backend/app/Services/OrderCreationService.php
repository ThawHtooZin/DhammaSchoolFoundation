<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Models\Item;
use App\Models\ItemVariant;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrderCreationService
{
    public function __construct(private readonly InventoryService $inventory) {}

    /**
     * @param  list<array{item_id?: int, variant_id?: int, quantity: int}>  $lines
     * @param  array{delivery_name: string, phone: string, address: string, township: string}  $delivery
     */
    public function create(User $user, array $lines, array $delivery): Order
    {
        return DB::transaction(function () use ($user, $lines, $delivery): Order {
            $variants = collect($lines)->map(function (array $line): ItemVariant {
                if (! empty($line['variant_id'])) {
                    return ItemVariant::query()->with('item')->findOrFail($line['variant_id']);
                }
                $item = Item::query()->with('defaultVariant')->findOrFail($line['item_id']);

                return $item->defaultVariant ?? throw ValidationException::withMessages(['items' => 'An item has no configured default variant.']);
            })->values();
            foreach ($lines as $index => $line) {
                if (! empty($line['item_id']) && (int) $line['item_id'] !== (int) $variants[$index]->item_id) {
                    throw ValidationException::withMessages(['items.'.$index.'.variant_id' => 'The selected variant does not belong to this item.']);
                }
            }
            $variantIds = $variants->pluck('id')->unique()->sort()->values()->all();
            $lockedVariants = ItemVariant::query()->with('item')
                ->whereIn('id', $variantIds)
                ->where('is_active', true)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            if ($lockedVariants->count() !== count(array_unique($variantIds))) {
                throw ValidationException::withMessages([
                    'items' => 'Every selected variant must exist and be active.',
                ]);
            }

            $requestedQuantities = [];
            $quantityFields = [];
            foreach ($lines as $index => $line) {
                $variantId = (int) ($line['variant_id'] ?? $variants[$index]->id);
                $requestedQuantities[$variantId] = ($requestedQuantities[$variantId] ?? 0)
                    + (int) $line['quantity'];
                $quantityFields[$variantId] = 'items.'.$index.'.quantity';
            }

            foreach ($requestedQuantities as $variantId => $quantity) {
                $this->inventory->assertVariantAvailable($lockedVariants->get($variantId), $quantity, $quantityFields[$variantId]);
            }

            $orderLines = [];
            $total = 0;

            foreach ($lines as $index => $line) {
                $variantId = (int) ($line['variant_id'] ?? $variants[$index]->id);
                $variant = $lockedVariants->get($variantId);
                $item = $variant->item;
                $quantity = (int) $line['quantity'];
                $lineSubtotal = $variant->price * $quantity;
                $total += $lineSubtotal;
                $orderLines[] = [
                    'item_id' => $item->id,
                    'variant_id' => $variant->id,
                    'option_values' => $variant->option_values ?: (object) [],
                    'item_name' => $item->name,
                    'unit_price' => $variant->price,
                    'quantity' => $quantity,
                    'subtotal' => $lineSubtotal,
                ];
            }

            foreach ($requestedQuantities as $variantId => $quantity) {
                $this->inventory->consumeVariant($lockedVariants->get($variantId), $quantity, $quantityFields[$variantId]);
            }

            $order = Order::query()->create([
                'user_id' => $user->id,
                'order_number' => 'DSF-'.now()->format('Ymd').'-'.Str::upper(Str::random(10)),
                ...$delivery,
                'subtotal' => $total,
                'total_amount' => $total,
                'status' => OrderStatus::PendingPayment,
            ]);

            $order->orderItems()->createMany($orderLines);

            return $order->load(['orderItems.item.categoryRecord', 'payments.paymentMethod']);
        });
    }
}
