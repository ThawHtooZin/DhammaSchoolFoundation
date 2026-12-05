<?php

namespace Database\Factories;

use App\Models\Item;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Item>
 */
class ItemFactory extends Factory
{
    protected $model = Item::class;

    public function definition(): array
    {
        return [
            'name' => fake()->words(3, true),
            'category' => fake()->randomElement(['Towels', 'Clothing', 'Uncategorized']),
            'description' => fake()->sentence(),
            'price' => fake()->numberBetween(1000, 100000),
            'image' => null,
            'is_active' => true,
            'stock_quantity' => 50,
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn (): array => ['is_active' => false]);
    }
}
