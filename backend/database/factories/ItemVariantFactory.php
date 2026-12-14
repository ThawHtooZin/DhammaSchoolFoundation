<?php

namespace Database\Factories;

use App\Models\Item;
use App\Models\ItemVariant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ItemVariant>
 */
class ItemVariantFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'item_id' => Item::factory(),
            'option_values' => ['Grade' => 'G1'],
            'option_signature' => hash('sha256', '{"Grade":"G1"}'),
            'price' => fake()->numberBetween(1000, 100000),
            'stock_quantity' => 20,
            'is_default' => false,
            'is_active' => true,
        ];
    }
}
