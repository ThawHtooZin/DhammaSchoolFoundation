<?php

namespace Database\Factories;

use App\Models\TotProfile;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<TotProfile> */
class TotProfileFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'position' => 'Teacher',
            'type' => 'technician',
            'photo_path' => null,
            'sort_order' => 0,
        ];
    }
}
