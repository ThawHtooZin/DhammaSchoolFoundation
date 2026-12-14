<?php

namespace Database\Factories;

use App\Models\Item;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<OrderItem>
 */
class OrderItemFactory extends Factory
{
    protected $model = OrderItem::class;

    public function configure(): static
    {
        return $this->afterCreating(function (OrderItem $orderItem): void {
            $item = $orderItem->item()->with('defaultVariant')->first();
            if ($item?->defaultVariant) {
                $orderItem->update([
                    'variant_id' => $item->defaultVariant->id,
                    'option_values' => $item->defaultVariant->option_values ?: (object) [],
                ]);
            }
        });
    }

    public function definition(): array
    {
        $unitPrice = fake()->numberBetween(1000, 100000);
        $quantity = fake()->numberBetween(1, 5);

        return [
            'order_id' => Order::factory(),
            'item_id' => Item::factory(),
            'variant_id' => null,
            'option_values' => [],
            'item_name' => fake()->words(3, true),
            'unit_price' => $unitPrice,
            'quantity' => $quantity,
            'subtotal' => $unitPrice * $quantity,
        ];
    }
}
