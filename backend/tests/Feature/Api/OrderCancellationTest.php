<?php

namespace Tests\Feature\Api;

use App\Enums\OrderStatus;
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
        $this->actingAs($user, 'web');

        $this->postJson("/api/orders/{$order->id}/cancel")->assertOk();

        $this->assertSame(OrderStatus::Cancelled, $order->fresh()->status);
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
        $this->actingAs($user, 'web');

        $this->postJson("/api/orders/{$order->id}/cancel")->assertUnprocessable();

        $this->assertSame(OrderStatus::PaymentRejected, $order->fresh()->status);
    }
}
