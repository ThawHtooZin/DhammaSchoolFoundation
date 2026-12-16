<?php

namespace Tests\Feature\Api;

use App\Models\PaymentMethod;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentMethodApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_users_see_only_active_payment_methods(): void
    {
        $active = PaymentMethod::factory()->create(['provider_name' => 'KBZPay']);
        PaymentMethod::factory()->inactive()->create(['provider_name' => 'WavePay']);
        $this->actingAs(User::factory()->create(), 'web');

        $this->getJson('/api/payment-methods')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $active->id)
            ->assertJsonPath('data.0.name', 'KBZPay')
            ->assertJsonPath('data.0.phone_number', $active->phone_number)
            ->assertJsonMissingPath('data.0.is_active');

        $this->assertDatabaseHas('payment_methods', ['id' => $active->id]);
    }
}
