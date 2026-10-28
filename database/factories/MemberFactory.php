<?php

namespace Database\Factories;

use App\Enums\MemberStatus;
use App\Models\Member;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Member>
 */
class MemberFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'status' => MemberStatus::Current,
            'slug' => Str::slug($name = fake()->unique()->name()),
            'name' => ['en' => $name],
            'email' => fake()->safeEmail(),
            'interests' => ['en' => 'HCI, UX'],
            'sections' => [],
            'links' => [],
            'sort' => null,
            'is_visible' => true,
        ];
    }
}
