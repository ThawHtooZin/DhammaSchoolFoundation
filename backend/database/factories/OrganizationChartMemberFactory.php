<?php

namespace Database\Factories;

use App\Models\OrganizationChartGroup;
use App\Models\OrganizationChartMember;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<OrganizationChartMember> */
class OrganizationChartMemberFactory extends Factory
{
    public function definition(): array
    {
        return [
            'group_id' => OrganizationChartGroup::factory(),
            'name' => fake()->name(),
            'photo_path' => null,
            'sort_order' => 0,
        ];
    }
}
