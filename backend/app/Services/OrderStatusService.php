<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderStatusService
{
    public function __construct(private readonly InventoryService $inventory) {}

    /**
     * @var array<string, list<OrderStatus>>
     */
    private const TRANSITIONS = [
        'pending_payment' => [OrderStatus::PaymentSubmitted, OrderStatus::Cancelled],
        'payment_submitted' => [OrderStatus::PaymentApproved, OrderStatus::PaymentRejected, OrderStatus::Cancelled],
        'payment_rejected' => [OrderStatus::PaymentSubmitted],
        'payment_approved' => [OrderStatus::Processing],
        'processing' => [OrderStatus::Delivered],
    ];

    public function transition(Order $order, OrderStatus $next): void
    {
        $current = $order->status;

        if (! in_array($next, self::TRANSITIONS[$current->value] ?? [], true)) {
            throw ValidationException::withMessages([
                'status' => "Order cannot transition from {$current->value} to {$next->value}.",
            ]);
        }

        $order->status = $next;

        if ($next === OrderStatus::Delivered) {
            $order->delivered_at = now();
        }

        $order->save();
    }

    public function cancelByUser(Order $order, int $userId): void
    {
        if ((int) $order->user_id !== $userId) {
            throw ValidationException::withMessages([
                'order' => 'The order does not belong to this user.',
            ]);
        }

        DB::transaction(function () use ($order): void {
            $lockedOrder = Order::query()->lockForUpdate()->findOrFail($order->id);
            $this->transition($lockedOrder, OrderStatus::Cancelled);
            $this->inventory->restoreCancelledOrder($lockedOrder);
        });
    }

    public function transitionByManagement(Order $order, OrderStatus $next): void
    {
        DB::transaction(function () use ($order, $next): void {
            $lockedOrder = Order::query()->lockForUpdate()->findOrFail($order->id);
            $this->transition($lockedOrder, $next);
        });
    }
}
