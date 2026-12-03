<?php

namespace Tests\Feature\Admin;

use App\Models\Item;
use App\Models\ManagementAccount;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ItemDeactivationTest extends TestCase
{
    use RefreshDatabase;

    public function test_deactivating_item_does_not_change_order_item_snapshot(): void
    {
        $role = Role::findOrCreate('Item Deactivator', 'management');
        $role->givePermissionTo(Permission::findOrCreate('items.activate', 'management'));
        $admin = ManagementAccount::create([
            'name' => 'Item Deactivator',
            'email' => 'item-deactivator@example.com',
            'password' => Hash::make('correct-horse-battery'),
        ]);
        $admin->assignRole($role);
        $item = Item::factory()->create(['name' => 'Original Item', 'price' => 7200]);
        $order = Order::factory()->for(User::factory()->create())->create();
        $line = OrderItem::factory()->for($order)->for($item)->create([
            'item_name' => 'Original Item',
            'unit_price' => 7200,
            'quantity' => 1,
            'subtotal' => 7200,
        ]);
        $this->actingAs($admin, 'management');

        $this->post(route('admin.items.activation', $item), ['is_active' => false])->assertRedirect();

        $this->assertFalse($item->fresh()->is_active);
        $this->assertSame('Original Item', $line->fresh()->item_name);
        $this->assertSame(7200, $line->fresh()->unit_price);
    }
}
