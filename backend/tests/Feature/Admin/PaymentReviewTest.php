<?php

namespace Tests\Feature\Admin;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Item;
use App\Models\ManagementAccount;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class PaymentReviewTest extends TestCase
{
    use RefreshDatabase;

    public function test_authorized_management_account_approves_payment_and_records_review_metadata(): void
    {
        $admin = $this->managementAccountWith('orders.approve-payment');
        $user = User::factory()->create();
        $item = Item::factory()->create();
        $cart = Cart::factory()->for($user)->create();
        CartItem::factory()->for($cart)->for($item->defaultVariant, 'variant')->create(['quantity' => 3]);
        $order = Order::factory()->for($user)->create([
            'status' => OrderStatus::PaymentSubmitted,
            'total_amount' => 18000,
        ]);
        OrderItem::factory()->for($order)->for($item)->create(['quantity' => 2]);
        $payment = Payment::factory()
            ->for($order)
            ->for(PaymentMethod::factory()->create())
            ->create(['amount' => 18000, 'status' => PaymentStatus::Pending]);
        $this->actingAs($admin, 'management');

        $this->post(route('admin.orders.payments.approve', [$order, $payment]))
            ->assertRedirect(route('admin.orders.show', $order));

        $payment->refresh();
        $this->assertSame(PaymentStatus::Approved, $payment->status);
        $this->assertSame($admin->id, $payment->reviewed_by);
        $this->assertNotNull($payment->reviewed_at);
        $this->assertSame(OrderStatus::PaymentApproved, $order->fresh()->status);
        $this->assertDatabaseHas('cart_items', [
            'cart_id' => $cart->id,
            'variant_id' => $item->defaultVariant->id,
            'quantity' => 3,
        ]);
    }

    public function test_authorized_rejection_requires_reason_and_updates_order_and_payment(): void
    {
        $admin = $this->managementAccountWith('orders.reject-payment');
        $order = Order::factory()->for(User::factory()->create())->create([
            'status' => OrderStatus::PaymentSubmitted,
        ]);
        $payment = Payment::factory()
            ->for($order)
            ->for(PaymentMethod::factory()->create())
            ->create(['status' => PaymentStatus::Pending]);
        $this->actingAs($admin, 'management');

        $this->post(route('admin.orders.payments.reject', [$order, $payment]), [])
            ->assertSessionHasErrors('rejection_reason');

        $this->post(route('admin.orders.payments.reject', [$order, $payment]), [
            'rejection_reason' => 'The transfer amount does not match.',
        ])->assertRedirect(route('admin.orders.show', $order));

        $payment->refresh();
        $this->assertSame(PaymentStatus::Rejected, $payment->status);
        $this->assertSame('The transfer amount does not match.', $payment->rejection_reason);
        $this->assertSame($admin->id, $payment->reviewed_by);
        $this->assertNotNull($payment->reviewed_at);
        $this->assertSame(OrderStatus::PaymentRejected, $order->fresh()->status);
    }

    public function test_rejected_payment_keeps_the_cart_unchanged(): void
    {
        $admin = $this->managementAccountWith('orders.reject-payment');
        $user = User::factory()->create();
        $item = Item::factory()->create();
        $cart = Cart::factory()->for($user)->create();
        CartItem::factory()->for($cart)->for($item->defaultVariant, 'variant')->create(['quantity' => 2]);
        $order = Order::factory()->for($user)->create([
            'status' => OrderStatus::PaymentSubmitted,
            'total_amount' => 18000,
        ]);
        OrderItem::factory()->for($order)->for($item)->create(['quantity' => 2]);
        $payment = Payment::factory()
            ->for($order)
            ->for(PaymentMethod::factory()->create())
            ->create(['amount' => 18000, 'status' => PaymentStatus::Pending]);
        $this->actingAs($admin, 'management');

        $this->post(route('admin.orders.payments.reject', [$order, $payment]), [
            'rejection_reason' => 'The transfer amount does not match.',
        ])->assertRedirect(route('admin.orders.show', $order));

        $this->assertDatabaseHas('cart_items', [
            'cart_id' => $cart->id,
            'variant_id' => $item->defaultVariant->id,
            'quantity' => 2,
        ]);
    }

    public function test_payment_review_rejects_a_mismatched_amount_or_non_pending_attempt(): void
    {
        $admin = $this->managementAccountWith('orders.approve-payment');
        $order = Order::factory()->for(User::factory()->create())->create([
            'status' => OrderStatus::PaymentSubmitted,
            'total_amount' => 18000,
        ]);
        $payment = Payment::factory()
            ->for($order)
            ->for(PaymentMethod::factory()->create())
            ->create(['amount' => 18001, 'status' => PaymentStatus::Pending]);
        $this->actingAs($admin, 'management');

        $this->post(route('admin.orders.payments.approve', [$order, $payment]))
            ->assertSessionHasErrors('payment');

        $payment->update(['amount' => 18000, 'status' => PaymentStatus::Rejected]);
        $this->post(route('admin.orders.payments.approve', [$order, $payment]))
            ->assertSessionHasErrors('payment');

        $this->assertSame(OrderStatus::PaymentSubmitted, $order->fresh()->status);
    }

    private function managementAccountWith(string $permissionName): ManagementAccount
    {
        $permission = Permission::findOrCreate($permissionName, 'management');
        $role = Role::findOrCreate('Payment Reviewer '.fake()->uuid(), 'management');
        $role->givePermissionTo($permission);
        $admin = ManagementAccount::create([
            'name' => 'Payment Reviewer',
            'email' => fake()->unique()->safeEmail(),
            'password' => Hash::make('correct-horse-battery'),
        ]);
        $admin->assignRole($role);

        return $admin;
    }
}
