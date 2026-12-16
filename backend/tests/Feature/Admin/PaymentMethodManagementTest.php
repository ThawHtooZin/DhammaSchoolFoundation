<?php

namespace Tests\Feature\Admin;

use App\Models\ManagementAccount;
use App\Models\Order;
use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class PaymentMethodManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_management_account_can_create_view_update_activate_and_deactivate_payment_methods(): void
    {
        $admin = $this->managementAccountWith([
            'payment-methods.view',
            'payment-methods.create',
            'payment-methods.update',
            'payment-methods.activate',
        ]);
        $this->actingAs($admin, 'management');

        Storage::fake('public');
        $this->get(route('admin.payment-methods.index'))->assertOk();
        $this->get(route('admin.payment-methods.create'))->assertOk();
        $this->post(route('admin.payment-methods.store'), [
            'provider_name' => 'KPay',
            'logo' => UploadedFile::fake()->image('kpay.png'),
            'account_name' => 'DSF Foundation',
            'phone_number' => '0912345678',
        ])->assertRedirect();
        $method = PaymentMethod::query()->where('phone_number', '0912345678')->firstOrFail();

        $this->get(route('admin.payment-methods.show', $method))
            ->assertOk()
            ->assertSee('0912345678');
        $this->get(route('admin.payment-methods.edit', $method))->assertOk();
        $this->patch(route('admin.payment-methods.update', $method), [
            'provider_name' => 'KBZPay',
            'account_name' => 'Dhamma School Foundation',
            'phone_number' => '0998765432',
        ])->assertRedirect(route('admin.payment-methods.show', $method));
        $this->assertSame('KBZPay', $method->fresh()->provider_name);

        $this->post(route('admin.payment-methods.activation', $method), ['is_active' => false])
            ->assertRedirect(route('admin.payment-methods.show', $method));
        $this->assertFalse($method->fresh()->is_active);
        $this->post(route('admin.payment-methods.activation', $method), ['is_active' => true])
            ->assertRedirect(route('admin.payment-methods.show', $method));
        $this->assertTrue($method->fresh()->is_active);
    }

    public function test_payment_method_changes_require_module_permissions(): void
    {
        $admin = $this->managementAccountWith(['payment-methods.view']);
        $method = PaymentMethod::factory()->create();
        $this->actingAs($admin, 'management');

        $this->get(route('admin.payment-methods.index'))
            ->assertOk()
            ->assertDontSee('Add payment method');
        $this->get(route('admin.payment-methods.create'))->assertForbidden();
        $this->post(route('admin.payment-methods.activation', $method), ['is_active' => false])->assertForbidden();
    }

    public function test_deactivating_a_referenced_payment_method_preserves_the_payment_reference(): void
    {
        $admin = $this->managementAccountWith(['payment-methods.activate']);
        $method = PaymentMethod::factory()->create();
        $order = Order::factory()->for(User::factory()->create())->create();
        $payment = Payment::factory()->for($order)->for($method)->create();
        $this->actingAs($admin, 'management');

        $this->post(route('admin.payment-methods.activation', $method), ['is_active' => false])
            ->assertRedirect();

        $this->assertFalse($method->fresh()->is_active);
        $this->assertSame($method->id, $payment->fresh()->payment_method_id);
    }

    /**
     * @param  list<string>  $permissions
     */
    private function managementAccountWith(array $permissions): ManagementAccount
    {
        $role = Role::findOrCreate('Payment Method Manager '.fake()->uuid(), 'management');
        $role->syncPermissions(array_map(
            fn (string $name) => Permission::findOrCreate($name, 'management'),
            $permissions,
        ));
        $admin = ManagementAccount::create([
            'name' => 'Payment Method Manager',
            'email' => fake()->unique()->safeEmail(),
            'password' => Hash::make('correct-horse-battery'),
        ]);
        $admin->assignRole($role);

        return $admin;
    }
}
