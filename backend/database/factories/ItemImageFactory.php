<?php

namespace Database\Factories;

use App\Models\ItemImage;
use App\Models\ItemVariant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ItemImage>
 */
class ItemImageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'variant_id' => ItemVariant::factory(),
            'image_path' => 'items/'.fake()->uuid().'.jpg',
            'alt_text' => fake()->words(3, true),
        ];
    }
}
