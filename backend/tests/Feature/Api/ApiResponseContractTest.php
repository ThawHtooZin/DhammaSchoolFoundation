<?php

namespace Tests\Feature\Api;

use App\Models\Item;
use App\Models\PaymentMethod;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiResponseContractTest extends TestCase
{
    use RefreshDatabase;

    public function test_commerce_responses_follow_documented_resource_and_error_shapes(): void
    {
        $user = User::factory()->create();
        $item = Item::factory()->create();
        PaymentMethod::factory()->create();
        $this->actingAs($user, 'web');

        $this->postJson('/api/orders', [
            'items' => [['item_id' => $item->id, 'quantity' => 1]],
            'delivery_name' => 'Test Recipient',
            'phone' => '09123456789',
            'address' => '1 Example Road',
            'township' => 'Sanchaung',
        ])
            ->assertCreated()
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'user_id',
                    'order_number',
                    'subtotal',
                    'total_amount',
                    'status',
                    'items',
                    'payments',
                ],
            ]);

        $this->getJson('/api/orders')
            ->assertOk()
            ->assertJsonStructure([
                'data' => [['id', 'order_number', 'status']],
                'links' => ['first', 'last', 'prev', 'next'],
                'meta' => ['current_page', 'per_page', 'last_page', 'total'],
            ]);

        $this->getJson('/api/payment-methods')
            ->assertOk()
            ->assertJsonStructure([
                'data' => [[
                    'id',
                    'name',
                    'account_name',
                    'account_number',
                    'instructions',
                ]],
            ]);

        $this->postJson('/api/orders', [])
            ->assertUnprocessable()
            ->assertJsonStructure([
                'message',
                'errors' => ['items'],
            ]);
    }
}
