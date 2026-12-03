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

class OrderStatusTest extends TestCase
{
    use RefreshDatabase;

    public function test_management_account_can_advance_eligible_orders_to_processing_and_delivered(): void
    {
        $admin = $this->managementAccountWithStatusPermission();
        $order = Order::factory()->for(User::factory()->create())
            ->create(['status' => OrderStatus::PaymentApproved]);
        $this->actingAs($admin, 'management');

        $this->patch(route('admin.orders.status', $order), ['status' => 'processing'])
            ->assertRedirect(route('admin.orders.show', $order));
        $this->assertSame(OrderStatus::Processing, $order->fresh()->status);

        $this->patch(route('admin.orders.status', $order), ['status' => 'delivered'])
            ->assertRedirect(route('admin.orders.show', $order));
        $this->assertSame(OrderStatus::Delivered, $order->fresh()->status);
        $this->assertNotNull($order->fresh()->delivered_at);
    }

    public function test_invalid_order_status_transitions_are_rejected(): void
    {
        $admin = $this->managementAccountWithStatusPermission();
        $order = Order::factory()->for(User::factory()->create())
            ->create(['status' => OrderStatus::Delivered]);
        $this->actingAs($admin, 'management');

        $this->patch(route('admin.orders.status', $order), ['status' => 'processing'])
            ->assertSessionHasErrors('status');
        $this->assertSame(OrderStatus::Delivered, $order->fresh()->status);
    }

    private function managementAccountWithStatusPermission(): ManagementAccount
    {
        $role = Role::findOrCreate('Order Status Manager', 'management');
        $role->givePermissionTo(Permission::findOrCreate('orders.update-status', 'management'));
        $admin = ManagementAccount::create([
            'name' => 'Order Status Manager',
            'email' => 'status-manager@example.com',
            'password' => Hash::make('correct-horse-battery'),
        ]);
        $admin->assignRole($role);

        return $admin;
    }
}
