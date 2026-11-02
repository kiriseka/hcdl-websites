<?php

namespace Database\Factories;

use App\Models\Album;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Album>
 */
class AlbumFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'slug' => Str::slug($title = fake()->unique()->words(3, true)),
            'title' => ['en' => $title],
            'event_date' => fake()->date(),
            'photos' => [],
            'is_published' => true,
        ];
    }
}
