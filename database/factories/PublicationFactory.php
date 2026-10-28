<?php

namespace Database\Factories;

use App\Models\Publication;
use App\Models\PublicationCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Publication>
 */
class PublicationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'publication_category_id' => PublicationCategory::factory(),
            'year' => fake()->numberBetween(2005, 2026),
            'citation' => fake()->sentence(12),
            'sort' => null,
            'is_visible' => true,
        ];
    }
}
