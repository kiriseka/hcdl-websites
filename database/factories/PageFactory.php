<?php

namespace Database\Factories;

use App\Models\Page;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Page>
 */
class PageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => ['ko' => $title = fake()->unique()->words(2, true), 'en' => $title],
            'slug' => Str::slug($title),
            'content' => [],
            'show_banner' => true,
            'is_published' => true,
        ];
    }
}
