<?php

namespace Tests\Feature\Api;

use App\Enums\OrderStatus;
use App\Models\Item;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_checkout_uses_cart_and_current_prices_then_clears_the_cart(): void
    {
        $user = User::factory()->create();
        $item = Item::factory()->create([
            'name' => 'Original item',
            'price' => 9000,
        ]);
        $this->actingAs($user, 'web');
        $this->postJson('/api/cart/items', ['item_id' => $item->id, 'quantity' => 2])->assertOk();

        $item->update(['name' => 'Current item', 'price' => 12000]);

        $response = $this->postJson('/api/checkout', [
            'delivery_name' => 'Test Recipient',
            'phone' => '09123456789',
            'address' => '1 Example Road',
            'township' => 'Sanchaung',
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.subtotal', 24000)
            ->assertJsonPath('data.total_amount', 24000)
            ->assertJsonPath('data.status', OrderStatus::PendingPayment->value)
            ->assertJsonPath('data.items.0.item_name', 'Current item')
            ->assertJsonPath('data.items.0.unit_price', 12000)
            ->assertJsonPath('data.items.0.quantity', 2);

        $this->assertDatabaseCount('orders', 1);
        $this->assertDatabaseCount('order_items', 1);
        $this->assertDatabaseCount('cart_items', 0);
        $this->assertDatabaseHas('carts', ['user_id' => $user->id]);
    }

    public function test_checkout_rejects_empty_or_inactive_carts_without_clearing_existing_items(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user, 'web');

        $this->postJson('/api/checkout', [])->assertUnprocessable();
        $this->assertDatabaseCount('orders', 0);

        $item = Item::factory()->create();
        $this->postJson('/api/cart/items', ['item_id' => $item->id, 'quantity' => 1])->assertOk();
        $item->update(['is_active' => false]);

        $this->postJson('/api/checkout', [
            'delivery_name' => 'Test Recipient',
            'phone' => '09123456789',
            'address' => '1 Example Road',
            'township' => 'Sanchaung',
        ])->assertUnprocessable();

        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseCount('cart_items', 1);
    }

    public function test_checkout_validation_and_persistence_failures_leave_cart_contents_unchanged(): void
    {
        $user = User::factory()->create();
        $item = Item::factory()->create();
        $this->actingAs($user, 'web');
        $this->postJson('/api/cart/items', ['item_id' => $item->id, 'quantity' => 2])->assertOk();

        $this->postJson('/api/checkout', ['delivery_name' => ''])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('delivery_name');
        $this->assertDatabaseCount('cart_items', 1);
        $this->postJson('/api/checkout', [
            'delivery_name' => 'Test Recipient',
            'phone' => '09123456789',
            'address' => '1 Example Road',
            'township' => 'Sanchaung',
            'total_amount' => 1,
        ])->assertUnprocessable();
        $this->assertDatabaseCount('cart_items', 1);

        Event::listen('eloquent.creating: '.OrderItem::class, function (): void {
            throw new \RuntimeException('Simulated order-item persistence failure.');
        });

        $this->postJson('/api/checkout', [
            'delivery_name' => 'Test Recipient',
            'phone' => '09123456789',
            'address' => '1 Example Road',
            'township' => 'Sanchaung',
        ])->assertServerError();

        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseCount('order_items', 0);
        $this->assertDatabaseCount('cart_items', 1);
    }
}
