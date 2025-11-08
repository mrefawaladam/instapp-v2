<?php

namespace Database\Factories;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Post>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'caption' => fake()->optional(0.8)->paragraph(),
            'visibility' => fake()->randomElement(['public', 'followers', 'private']),
            'location' => fake()->optional(0.3)->city(),
            'is_deleted' => false,
        ];
    }
}

