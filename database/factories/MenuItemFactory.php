<?php

namespace Database\Factories;

use App\Enums\MenuItemType;
use App\Models\MenuItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MenuItem>
 */
class MenuItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'label' => ['ko' => $label = fake()->word(), 'en' => $label],
            'type' => MenuItemType::Url,
            'url' => fake()->url(),
            'is_visible' => true,
            'sort' => null,
        ];
    }
}
