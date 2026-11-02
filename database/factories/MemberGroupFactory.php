<?php

namespace Database\Factories;

use App\Models\MemberGroup;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MemberGroup>
 */
class MemberGroupFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => ['ko' => '박사과정', 'en' => 'Ph.D. Students'],
            'sort' => null,
        ];
    }
}
