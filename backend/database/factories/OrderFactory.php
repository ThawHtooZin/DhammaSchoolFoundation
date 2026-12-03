<?php

namespace Database\Factories;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    protected $model = Order::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'order_number' => 'DSF-'.Str::upper(Str::random(10)),
            'delivery_name' => fake()->name(),
            'phone' => fake()->numerify('09#########'),
            'address' => fake()->address(),
            'township' => fake()->city(),
            'subtotal' => 10000,
            'total_amount' => 10000,
            'status' => OrderStatus::PendingPayment,
        ];
    }
}
