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
            'authors' => fake()->lastName().', '.fake()->randomLetter().'., & '.fake()->lastName().', '.fake()->randomLetter().'.',
            'title' => fake()->sentence(8),
            'venue' => fake()->company().' Journal',
            'volume' => (string) fake()->numberBetween(1, 60),
            'pages' => fake()->numberBetween(1, 400).'-'.fake()->numberBetween(401, 800),
            'citation' => null,
            'sort' => null,
            'is_visible' => true,
        ];
    }
}
