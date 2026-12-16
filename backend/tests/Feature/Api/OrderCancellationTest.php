<?php

namespace Tests\Feature\Api;

use App\Enums\OrderStatus;
use App\Models\Item;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderCancellationTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_cancel_eligible_order_before_payment_approval(): void
    {
        $user = User::factory()->create();
        $order = Order::factory()->for($user)->create(['status' => OrderStatus::PendingPayment]);
        $item = Item::factory()->create();
        $variant = $item->defaultVariant()->firstOrFail();
        $variant->update(['stock_quantity' => 4]);
        $order->orderItems()->create([
            'item_id' => $item->id,
            'variant_id' => $variant->id,
            'item_name' => $item->name,
            'unit_price' => $item->price,
            'quantity' => 2,
            'subtotal' => $item->price * 2,
        ]);
        $this->actingAs($user, 'web');

        $this->postJson("/api/orders/{$order->id}/cancel")->assertOk();

        $this->assertSame(OrderStatus::Cancelled, $order->fresh()->status);
        $this->assertSame(6, $item->fresh()->stock_quantity);
        $this->postJson("/api/orders/{$order->id}/cancel")->assertUnprocessable();
        $this->assertSame(6, $item->fresh()->stock_quantity);
    }

    public function test_cancelling_a_payment_submitted_order_restores_stock_once(): void
    {
        $user = User::factory()->create();
        $order = Order::factory()->for($user)->create(['status' => OrderStatus::PaymentSubmitted]);
        $item = Item::factory()->create();
        $variant = $item->defaultVariant()->firstOrFail();
        $variant->update(['stock_quantity' => 1]);
        $order->orderItems()->create([
            'item_id' => $item->id,
            'variant_id' => $variant->id,
            'item_name' => $item->name,
            'unit_price' => $item->price,
            'quantity' => 3,
            'subtotal' => $item->price * 3,
        ]);
        $this->actingAs($user, 'web');

        $this->postJson("/api/orders/{$order->id}/cancel")->assertOk();

        $this->assertSame(4, $item->fresh()->stock_quantity);
    }

    public function test_user_cannot_cancel_approved_order_or_another_users_order(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $approvedOrder = Order::factory()->for($user)->create(['status' => OrderStatus::PaymentApproved]);
        $otherOrder = Order::factory()->for($other)->create();
        $this->actingAs($user, 'web');

        $this->postJson("/api/orders/{$approvedOrder->id}/cancel")->assertUnprocessable();
        $this->postJson("/api/orders/{$otherOrder->id}/cancel")->assertForbidden();
    }

    public function test_user_cannot_cancel_a_rejected_order_that_can_be_resubmitted(): void
    {
        $user = User::factory()->create();
        $order = Order::factory()->for($user)->create(['status' => OrderStatus::PaymentRejected]);
        $item = Item::factory()->create();
        $variant = $item->defaultVariant()->firstOrFail();
        $variant->update(['stock_quantity' => 2]);
        $order->orderItems()->create([
            'item_id' => $item->id,
            'variant_id' => $variant->id,
            'item_name' => $item->name,
            'unit_price' => $item->price,
            'quantity' => 3,
            'subtotal' => $item->price * 3,
        ]);
        $this->actingAs($user, 'web');

        $this->postJson("/api/orders/{$order->id}/cancel")->assertUnprocessable();

        $this->assertSame(OrderStatus::PaymentRejected, $order->fresh()->status);
        $this->assertSame(2, $item->fresh()->stock_quantity);
    }
}
