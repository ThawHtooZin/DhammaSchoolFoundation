<?php

namespace Tests\Feature\Api;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderOwnershipTest extends TestCase
{
    use RefreshDatabase;

    public function test_users_can_list_and_view_only_their_own_orders(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $ownOrder = Order::factory()->for($owner)->create();
        $otherOrder = Order::factory()->for($other)->create();
        $this->actingAs($owner, 'web');

        $this->getJson('/api/orders')
            ->assertOk()
            ->assertJsonFragment(['id' => $ownOrder->id])
            ->assertJsonMissing(['id' => $otherOrder->id]);

        $this->getJson("/api/orders/{$ownOrder->id}")
            ->assertOk()
            ->assertJsonPath('data.id', $ownOrder->id);

        $this->getJson("/api/orders/{$otherOrder->id}")->assertForbidden();
    }
}
