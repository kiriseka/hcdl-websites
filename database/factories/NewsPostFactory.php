<?php

namespace Database\Factories;

use App\Enums\NewsType;
use App\Models\NewsPost;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<NewsPost>
 */
class NewsPostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'slug' => Str::slug($title = fake()->unique()->sentence(4)),
            'type' => NewsType::News,
            'title' => ['en' => $title],
            'excerpt' => ['en' => fake()->sentence()],
            'body' => ['en' => '<p>'.fake()->paragraph().'</p>'],
            'published_at' => now()->subDay(),
            'is_pinned' => false,
            'is_published' => true,
        ];
    }
}
