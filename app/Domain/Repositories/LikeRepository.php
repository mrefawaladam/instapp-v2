<?php

namespace App\Domain\Repositories;

use App\Domain\Contracts\Repositories\LikeRepositoryInterface;
use App\Models\Like;
use Illuminate\Support\Facades\DB;

class LikeRepository implements LikeRepositoryInterface
{
    /**
     * Check if user has liked a post
     */
    public function isLiked(int $userId, int $postId): bool
    {
        return DB::table('likes')
            ->where('user_id', $userId)
            ->where('post_id', $postId)
            ->exists();
    }

    /**
     * Like a post
     */
    public function like(int $userId, int $postId): bool
    {
        // Check if already liked
        if ($this->isLiked($userId, $postId)) {
            return false;
        }

        try {
            return DB::table('likes')->insert([
                'user_id' => $userId,
                'post_id' => $postId,
                'created_at' => now(),
            ]);
        } catch (\Exception $e) {
            // If unique constraint violation, return false
            return false;
        }
    }

    /**
     * Unlike a post
     */
    public function unlike(int $userId, int $postId): bool
    {
        return DB::table('likes')
            ->where('user_id', $userId)
            ->where('post_id', $postId)
            ->delete() > 0;
    }

    /**
     * Get likes count for a post
     */
    public function getLikesCount(int $postId): int
    {
        return DB::table('likes')
            ->where('post_id', $postId)
            ->count();
    }
}

