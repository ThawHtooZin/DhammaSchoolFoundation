<?php

namespace Tests\Feature\Admin;

use App\Enums\OrderStatus;
use App\Models\ManagementAccount;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class OrderDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_management_account_can_view_and_filter_orders_with_permissions(): void
    {
        $role = Role::findOrCreate('Order Viewer', 'management');
        $role->syncPermissions([
            Permission::findOrCreate('orders.view', 'management'),
            Permission::findOrCreate('orders.filter', 'management'),
        ]);
        $admin = ManagementAccount::create([
            'name' => 'Order Viewer',
            'email' => 'order-viewer@example.com',
            'password' => Hash::make('correct-horse-battery'),
        ]);
        $admin->assignRole($role);
        $pending = Order::factory()->for(User::factory()->create())->create([
            'order_number' => 'DSF-ORDER-PENDING',
            'status' => OrderStatus::PendingPayment,
        ]);
        $delivered = Order::factory()->for(User::factory()->create())->create([
            'order_number' => 'DSF-ORDER-DELIVERED',
            'status' => OrderStatus::Delivered,
        ]);
        $this->actingAs($admin, 'management');

        $this->get(route('admin.orders.index'))
            ->assertOk()
            ->assertSee($pending->order_number)
            ->assertSee($delivered->order_number);
        $this->get(route('admin.orders.show', $pending))
            ->assertOk()
            ->assertSee($pending->order_number);

        $this->get(route('admin.orders.index', ['status' => 'delivered']))
            ->assertOk()
            ->assertSee($delivered->order_number)
            ->assertDontSee($pending->order_number);
    }

    public function test_filtering_requires_filter_permission_in_addition_to_view_permission(): void
    {
        $role = Role::findOrCreate('Unfiltered Order Viewer', 'management');
        $role->givePermissionTo(Permission::findOrCreate('orders.view', 'management'));
        $admin = ManagementAccount::create([
            'name' => 'Unfiltered Viewer',
            'email' => 'unfiltered-viewer@example.com',
            'password' => Hash::make('correct-horse-battery'),
        ]);
        $admin->assignRole($role);
        $this->actingAs($admin, 'management');

        $this->get(route('admin.orders.index', ['status' => 'delivered']))->assertForbidden();
    }
}
