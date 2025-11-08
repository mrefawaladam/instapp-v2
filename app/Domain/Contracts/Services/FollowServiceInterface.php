<?php

namespace App\Domain\Contracts\Services;

interface FollowServiceInterface extends BaseServiceInterface
{
    /**
     * Follow a user
     *
     * @param int $followerId
     * @param int $followingId
     * @return bool
     */
    public function follow(int $followerId, int $followingId): bool;

    /**
     * Unfollow a user
     *
     * @param int $followerId
     * @param int $followingId
     * @return bool
     */
    public function unfollow(int $followerId, int $followingId): bool;

    /**
     * Check if user is following another user
     *
     * @param int $followerId
     * @param int $followingId
     * @return bool
     */
    public function isFollowing(int $followerId, int $followingId): bool;

    /**
     * Get followers count
     *
     * @param int $userId
     * @return int
     */
    public function getFollowersCount(int $userId): int;

    /**
     * Get following count
     *
     * @param int $userId
     * @return int
     */
    public function getFollowingCount(int $userId): int;
}

