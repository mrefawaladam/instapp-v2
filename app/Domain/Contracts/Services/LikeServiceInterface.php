<?php

namespace App\Domain\Contracts\Services;

interface LikeServiceInterface extends BaseServiceInterface
{
    /**
     * Toggle like on a post (like if not liked, unlike if liked)
     *
     * @param int $userId
     * @param int $postId
     * @return array{is_liked: bool, likes_count: int}
     */
    public function toggleLike(int $userId, int $postId): array;

    /**
     * Check if user has liked a post
     *
     * @param int $userId
     * @param int $postId
     * @return bool
     */
    public function isLiked(int $userId, int $postId): bool;

    /**
     * Get likes count for a post
     *
     * @param int $postId
     * @return int
     */
    public function getLikesCount(int $postId): int;
}

