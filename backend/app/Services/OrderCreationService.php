<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Models\Item;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrderCreationService
{
    public function __construct(private readonly InventoryService $inventory) {}

    /**
     * @param  list<array{item_id: int, quantity: int}>  $lines
     * @param  array{delivery_name: string, phone: string, address: string, township: string}  $delivery
     */
    public function create(User $user, array $lines, array $delivery): Order
    {
        return DB::transaction(function () use ($user, $lines, $delivery): Order {
            $itemIds = array_column($lines, 'item_id');
            $items = Item::query()
                ->whereIn('id', $itemIds)
                ->where('is_active', true)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            if ($items->count() !== count(array_unique($itemIds))) {
                throw ValidationException::withMessages([
                    'items' => 'Every selected item must exist and be active.',
                ]);
            }

            $requestedQuantities = [];
            $quantityFields = [];
            foreach ($lines as $index => $line) {
                $itemId = (int) $line['item_id'];
                $requestedQuantities[$itemId] = ($requestedQuantities[$itemId] ?? 0)
                    + (int) $line['quantity'];
                $quantityFields[$itemId] = 'items.'.$index.'.quantity';
            }

            foreach ($requestedQuantities as $itemId => $quantity) {
                $this->inventory->assertAvailable(
                    $items->get($itemId),
                    $quantity,
                    $quantityFields[$itemId],
                );
            }

            $orderLines = [];
            $total = 0;

            foreach ($lines as $line) {
                $item = $items->get($line['item_id']);
                $quantity = (int) $line['quantity'];
                $lineSubtotal = $item->price * $quantity;
                $total += $lineSubtotal;
                $orderLines[] = [
                    'item_id' => $item->id,
                    'item_name' => $item->name,
                    'unit_price' => $item->price,
                    'quantity' => $quantity,
                    'subtotal' => $lineSubtotal,
                ];
            }

            foreach ($requestedQuantities as $itemId => $quantity) {
                $this->inventory->consume(
                    $items->get($itemId),
                    $quantity,
                    $quantityFields[$itemId],
                );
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

            return $order->load(['orderItems.item', 'payments.paymentMethod']);
        });
    }
}
