<?php

namespace Tests\Feature;

use App\Models\CartItem;
use App\Models\Category;
use App\Models\Item;
use App\Models\ManagementAccount;
use App\Models\OrderItem;
use Database\Seeders\AdminAccessSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StoreCatalogDeletionTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_delete_a_sold_item_and_keep_its_order_history(): void
    {
        $this->withoutVite();
        $this->signInAsAdministrator();
        $item = Item::factory()->create();
        $line = OrderItem::factory()->create(['item_id' => $item->id]);
        $cartLine = CartItem::factory()->create(['variant_id' => $item->defaultVariant->id]);

        $this->get(route('admin.items.show', $item))
            ->assertOk()
            ->assertSee(route('admin.items.destroy', $item));

        $this->delete(route('admin.items.destroy', $item))
            ->assertRedirect(route('admin.items.index'));

        $this->assertSoftDeleted($item);
        $this->assertModelMissing($cartLine);
        $this->assertSame($item->id, $line->fresh()->item->id);
        $this->getJson(route('api.items.show', $item))->assertNotFound();
    }

    public function test_admin_can_delete_a_category_while_keeping_its_products_available(): void
    {
        $this->withoutVite();
        $this->signInAsAdministrator();
        $category = Category::factory()->create();
        $item = Item::factory()->create(['category_id' => $category->id]);

        $this->get(route('admin.categories.index'))
            ->assertOk()
            ->assertSee(route('admin.categories.destroy', $category));

        $this->delete(route('admin.categories.destroy', $category))
            ->assertRedirect(route('admin.categories.index'));

        $this->assertModelMissing($category);
        $this->assertNull($item->fresh()->category_id);
        $this->getJson(route('api.items.show', $item))
            ->assertOk()
            ->assertJsonPath('data.category', 'Uncategorized');
    }

    public function test_management_account_without_delete_permissions_cannot_delete_catalog_records(): void
    {
        $item = Item::factory()->create();
        $this->actingAs($this->createManagementAccount(), 'management');

        $this->delete(route('admin.items.destroy', $item))->assertForbidden();
        $this->delete(route('admin.categories.destroy', $item->categoryRecord))->assertForbidden();
    }

    private function createManagementAccount(): ManagementAccount
    {
        return ManagementAccount::create([
            'name' => 'Store manager',
            'email' => fake()->unique()->safeEmail(),
            'password' => fake()->uuid(),
        ]);
    }

    private function signInAsAdministrator(): void
    {
        $this->seed(AdminAccessSeeder::class);
        $account = $this->createManagementAccount();
        $account->assignRole('Administrator');
        $this->actingAs($account, 'management');
    }
}
