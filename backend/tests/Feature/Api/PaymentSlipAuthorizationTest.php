<?php

namespace Tests\Feature\Api;

use App\Models\Order;
use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PaymentSlipAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_the_order_owner_can_view_a_private_payment_slip(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('payment-slips/private.jpg', 'private slip');
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $order = Order::factory()->for($owner)->create();
        $payment = Payment::factory()
            ->for($order)
            ->for(PaymentMethod::factory()->create())
            ->create(['slip_image' => 'payment-slips/private.jpg']);

        $this->actingAs($owner, 'web')
            ->get(route('api.orders.payments.slip', [$order, $payment]))
            ->assertOk();

        Auth::forgetGuards();
        $this->actingAs($other, 'web')
            ->get(route('api.orders.payments.slip', [$order, $payment]))
            ->assertForbidden();
    }
}
