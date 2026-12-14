<?php

namespace Database\Factories;

use App\Models\Category;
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
            'category_id' => Category::factory(),
            'options' => (object) [],
            'is_active' => true,
        ];
    }

    public function configure(): static
    {
        return $this->afterCreating(function (Item $item): void {
            $item->variants()->firstOrCreate([
                'option_signature' => hash('sha256', '{}'),
            ], [
                'option_values' => (object) [],
                'price' => fake()->numberBetween(1000, 100000),
                'stock_quantity' => 50,
                'is_default' => true,
                'is_active' => true,
            ]);
        });
    }

    public function inactive(): static
    {
        return $this->state(fn (): array => ['is_active' => false]);
    }
}
