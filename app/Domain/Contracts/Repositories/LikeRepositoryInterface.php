<?php

namespace App\Domain\Contracts\Repositories;

interface LikeRepositoryInterface
{
    /**
     * Check if user has liked a post
     *
     * @param int $userId
     * @param int $postId
     * @return bool
     */
    public function isLiked(int $userId, int $postId): bool;

    /**
     * Like a post
     *
     * @param int $userId
     * @param int $postId
     * @return bool
     */
    public function like(int $userId, int $postId): bool;

    /**
     * Unlike a post
     *
     * @param int $userId
     * @param int $postId
     * @return bool
     */
    public function unlike(int $userId, int $postId): bool;

    /**
     * Get likes count for a post
     *
     * @param int $postId
     * @return int
     */
    public function getLikesCount(int $postId): int;
}

