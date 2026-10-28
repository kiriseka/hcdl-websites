<?php

namespace Database\Factories;

use App\Models\PublicationCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PublicationCategory>
 */
class PublicationCategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => ['en' => 'International Journals'],
            'sort' => null,
        ];
    }
}
