<?php

namespace Database\Factories;

use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Comment>
 */
class CommentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'post_id' => Post::factory(),
            'user_id' => User::factory(),
            'parent_comment_id' => null,
            'content' => fake()->sentence(),
            'is_deleted' => false,
        ];
    }

    /**
     * Indicate that the comment is a reply to another comment.
     */
    public function reply(int $parentCommentId): static
    {
        return $this->state(fn (array $attributes) => [
            'parent_comment_id' => $parentCommentId,
        ]);
    }
}

