<?php

namespace Database\Factories;

use App\Models\Project;
use App\Models\ProjectGroup;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Project>
 */
class ProjectFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'project_group_id' => ProjectGroup::factory(),
            'title' => ['en' => fake()->sentence()],
            'sponsor' => ['en' => fake()->company()],
            'period' => '2024-2025',
            'sort' => null,
            'is_visible' => true,
        ];
    }
}
