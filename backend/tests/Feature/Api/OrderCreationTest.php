<?php

namespace Tests\Feature\Api;

use App\Models\Item;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderCreationTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_creates_order_using_server_totals_and_item_snapshots(): void
    {
        $user = User::factory()->create();
        $item = Item::factory()->create(['name' => 'Original Name']);
        $item->defaultVariant()->update(['price' => 12500, 'stock_quantity' => 3]);
        $this->actingAs($user, 'web');

        $response = $this->postJson('/api/orders', [
            'items' => [
                ['item_id' => $item->id, 'quantity' => 2],
            ],
            'delivery_name' => 'Test Recipient',
            'phone' => '09123456789',
            'address' => '1 Example Road',
            'township' => 'Sanchaung',
            'total_amount' => 1,
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.user_id', $user->id)
            ->assertJsonPath('data.subtotal', 25000)
            ->assertJsonPath('data.total_amount', 25000)
            ->assertJsonPath('data.status', 'pending_payment');

        $order = Order::query()->firstOrFail();
        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'item_id' => $item->id,
            'item_name' => 'Original Name',
            'unit_price' => 12500,
            'quantity' => 2,
            'subtotal' => 25000,
        ]);

        $item->update(['name' => 'Renamed']);
        $item->defaultVariant()->update(['price' => 500]);
        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'item_name' => 'Original Name',
            'unit_price' => 12500,
        ]);
        $this->assertSame(1, $item->fresh()->stock_quantity);
    }

    public function test_order_creation_rejects_quantities_above_stock_without_decrementing_or_creating_orders(): void
    {
        $user = User::factory()->create();
        $item = Item::factory()->create();
        $item->defaultVariant()->update(['stock_quantity' => 1]);
        $this->actingAs($user, 'web');

        $this->postJson('/api/orders', [
            'items' => [['item_id' => $item->id, 'quantity' => 2]],
            'delivery_name' => 'Test Recipient',
            'phone' => '09123456789',
            'address' => '1 Example Road',
            'township' => 'Sanchaung',
        ])->assertUnprocessable()
            ->assertJsonValidationErrors('items.0.quantity');

        $this->assertDatabaseCount('orders', 0);
        $this->assertSame(1, $item->fresh()->stock_quantity);
    }

    public function test_order_creation_rejects_inactive_items_and_non_positive_quantities(): void
    {
        $user = User::factory()->create();
        $inactive = Item::factory()->inactive()->create();
        $this->actingAs($user, 'web');

        $payload = [
            'items' => [['item_id' => $inactive->id, 'quantity' => 1]],
            'delivery_name' => 'Test Recipient',
            'phone' => '09123456789',
            'address' => '1 Example Road',
            'township' => 'Sanchaung',
        ];

        $this->postJson('/api/orders', $payload)
            ->assertUnprocessable()
            ->assertJsonValidationErrors('items.0.item_id');

        $payload['items'][0]['item_id'] = Item::factory()->create()->id;
        $payload['items'][0]['quantity'] = 0;

        $this->postJson('/api/orders', $payload)
            ->assertUnprocessable()
            ->assertJsonValidationErrors('items.0.quantity');
    }
}
