<?php

namespace Tests\Feature\Admin;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\ManagementAccount;
use App\Models\Order;
use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class OrderAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_management_routes_and_actions_require_permissions(): void
    {
        $role = Role::findOrCreate('Order No Access', 'management');
        $admin = ManagementAccount::create([
            'name' => 'No Order Access',
            'email' => 'no-order-access@example.com',
            'password' => Hash::make('correct-horse-battery'),
        ]);
        $admin->assignRole($role);
        $order = Order::factory()->for(User::factory()->create())->create();
        $this->actingAs($admin, 'management');

        $this->get(route('admin.orders.index'))->assertForbidden();
        $this->get(route('admin.orders.show', $order))->assertForbidden();
    }

    public function test_authorized_management_account_can_view_payment_slip(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('payment-slips/admin-view.jpg', 'slip');
        $role = Role::findOrCreate('Order Slip Viewer', 'management');
        $role->givePermissionTo(Permission::findOrCreate('orders.view', 'management'));
        $admin = ManagementAccount::create([
            'name' => 'Order Slip Viewer',
            'email' => 'order-slip-viewer@example.com',
            'password' => Hash::make('correct-horse-battery'),
        ]);
        $admin->assignRole($role);
        $order = Order::factory()->for(User::factory()->create())
            ->create(['status' => OrderStatus::PaymentSubmitted]);
        $payment = Payment::factory()
            ->for($order)
            ->for(PaymentMethod::factory()->create())
            ->create([
                'slip_image' => 'payment-slips/admin-view.jpg',
                'status' => PaymentStatus::Pending,
            ]);
        $this->actingAs($admin, 'management');

        $this->get(route('admin.orders.payments.slip', [$order, $payment]))->assertOk();
    }
}
