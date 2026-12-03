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
        $active = PaymentMethod::factory()->create(['name' => 'Active KPay']);
        PaymentMethod::factory()->inactive()->create(['name' => 'Inactive Account']);
        $this->actingAs(User::factory()->create(), 'web');

        $this->getJson('/api/payment-methods')
            ->assertOk()
            ->assertJsonFragment(['name' => 'Active KPay'])
            ->assertJsonMissing(['name' => 'Inactive Account'])
            ->assertJsonMissingPath('data.0.is_active');

        $this->assertDatabaseHas('payment_methods', ['id' => $active->id]);
    }
}
