<?php

namespace Tests\Feature\Api;

use App\Models\Category;
use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CartApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_cart_endpoints_require_authentication_and_return_the_current_users_cart(): void
    {
        $this->getJson('/api/cart')->assertUnauthorized();
        $this->postJson('/api/cart/items', ['item_id' => 1, 'quantity' => 1])->assertUnauthorized();

        $user = User::factory()->create();
        $this->actingAs($user, 'web');

        $this->getJson('/api/cart')
            ->assertOk()
            ->assertJsonPath('data.items', [])
            ->assertJsonPath('data.subtotal', 0);

        $this->assertDatabaseHas('carts', ['user_id' => $user->id]);
    }

    public function test_adding_items_increments_the_existing_line_and_uses_current_database_prices(): void
    {
        config(['filesystems.disks.public.url' => 'http://localhost:8000/storage']);
        Storage::fake('public');
        Storage::disk('public')->put('items/cart-item.jpg', 'image-content');
        $user = User::factory()->create();
        $category = Category::factory()->create(['name' => 'Books']);
        $item = Item::factory()->create(['name' => 'Cart Item', 'category_id' => $category->id]);
        $variant = $item->defaultVariant()->firstOrFail();
        $variant->update(['price' => 12500]);
        $variant->images()->create(['image_path' => 'items/cart-item.jpg']);
        $this->actingAs($user, 'web');

        $this->postJson('/api/cart/items', ['item_id' => $item->id, 'quantity' => 2])
            ->assertOk()
            ->assertJsonPath('data.items.0.quantity', 2)
            ->assertJsonPath('data.items.0.unit_price', 12500)
            ->assertJsonPath('data.items.0.subtotal', 25000)
            ->assertJsonPath('data.subtotal', 25000);

        $variant->update(['price' => 15000]);

        $this->postJson('/api/cart/items', ['item_id' => $item->id, 'quantity' => 3])
            ->assertOk()
            ->assertJsonPath('data.items.0.name', 'Cart Item')
            ->assertJsonPath('data.items.0.category', 'Books')
            ->assertJsonPath('data.items.0.image_url', $item->imageUrl())
            ->assertJsonPath('data.items.0.quantity', 5)
            ->assertJsonPath('data.items.0.unit_price', 15000)
            ->assertJsonPath('data.items.0.subtotal', 75000)
            ->assertJsonPath('data.subtotal', 75000);

        $this->assertDatabaseCount('cart_items', 1);
    }

    public function test_cart_add_and_update_reject_aggregate_quantities_above_current_stock(): void
    {
        $user = User::factory()->create();
        $item = Item::factory()->create();
        $variant = $item->defaultVariant()->firstOrFail();
        $variant->update(['stock_quantity' => 3]);
        $this->actingAs($user, 'web');

        $this->postJson('/api/cart/items', ['item_id' => $item->id, 'quantity' => 2])
            ->assertOk()
            ->assertJsonPath('data.items.0.max_stock', 3);
        $this->postJson('/api/cart/items', ['item_id' => $item->id, 'quantity' => 1])
            ->assertOk()
            ->assertJsonPath('data.items.0.quantity', 3);

        $this->postJson('/api/cart/items', ['item_id' => $item->id, 'quantity' => 1])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('quantity');
        $this->patchJson("/api/cart/items/{$item->id}", ['quantity' => 4])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('quantity');

        $this->assertDatabaseHas('cart_items', [
            'variant_id' => $variant->id,
            'quantity' => 3,
        ]);
    }

    public function test_cart_rejects_inactive_items_invalid_quantities_and_forged_prices(): void
    {
        $user = User::factory()->create();
        $active = Item::factory()->create();
        $inactive = Item::factory()->inactive()->create();
        $this->actingAs($user, 'web');

        $this->postJson('/api/cart/items', ['item_id' => $inactive->id, 'quantity' => 1])
            ->assertUnprocessable();
        $this->postJson('/api/cart/items', ['item_id' => $active->id, 'quantity' => 0])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('quantity');
        $this->postJson('/api/cart/items', [
            'item_id' => $active->id,
            'quantity' => 1,
            'unit_price' => 1,
            'subtotal' => 1,
        ])->assertUnprocessable();

        $this->assertDatabaseCount('cart_items', 0);
    }

    public function test_cart_quantity_update_remove_clear_and_user_scoping(): void
    {
        $owner = User::factory()->create();
        $item = Item::factory()->create();
        $item->defaultVariant()->update(['price' => 4000]);
        $this->actingAs($owner, 'web');
        $this->postJson('/api/cart/items', ['item_id' => $item->id, 'quantity' => 2])->assertOk();

        $this->patchJson("/api/cart/items/{$item->id}", ['quantity' => 4])
            ->assertOk()
            ->assertJsonPath('data.items.0.quantity', 4)
            ->assertJsonPath('data.items.0.subtotal', 16000);

        $this->deleteJson("/api/cart/items/{$item->id}")
            ->assertOk()
            ->assertJsonPath('data.items', []);
        $this->postJson('/api/cart/items', ['item_id' => $item->id, 'quantity' => 1])->assertOk();
        $this->deleteJson('/api/cart')
            ->assertOk()
            ->assertJsonPath('data.items', [])
            ->assertJsonPath('data.subtotal', 0);
        $this->assertDatabaseHas('carts', ['user_id' => $owner->id]);
        $this->assertDatabaseCount('cart_items', 0);
    }

    public function test_users_cannot_update_or_remove_another_users_cart_items(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $item = Item::factory()->create();
        $cart = $owner->cart()->create();
        $variant = $item->defaultVariant()->firstOrFail();
        $cart->cartItems()->create(['variant_id' => $variant->id, 'quantity' => 2]);
        $this->actingAs($other, 'web');

        $this->patchJson("/api/cart/items/{$item->id}", ['quantity' => 8])->assertNotFound();
        $this->deleteJson("/api/cart/items/{$item->id}")->assertNotFound();

        $this->assertDatabaseHas('cart_items', [
            'cart_id' => $cart->id,
            'variant_id' => $variant->id,
            'quantity' => 2,
        ]);
    }
}
