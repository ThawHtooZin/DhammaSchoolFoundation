<?php

namespace Database\Factories;

use App\Models\OrganizationChartGroup;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<OrganizationChartGroup> */
class OrganizationChartGroupFactory extends Factory
{
    public function definition(): array
    {
        return ['name' => fake()->unique()->jobTitle(), 'sort_order' => 0];
    }
}
