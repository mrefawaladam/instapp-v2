<?php

namespace App\Domain\Contracts\Repositories;

interface FollowRepositoryInterface
{
    /**
     * Check if user is following another user
     *
     * @param int $followerId
     * @param int $followingId
     * @return bool
     */
    public function isFollowing(int $followerId, int $followingId): bool;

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
     * Get followers count for a user
     *
     * @param int $userId
     * @return int
     */
    public function getFollowersCount(int $userId): int;

    /**
     * Get following count for a user
     *
     * @param int $userId
     * @return int
     */
    public function getFollowingCount(int $userId): int;

    /**
     * Get followers list
     *
     * @param int $userId
     * @param int $perPage
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function getFollowers(int $userId, int $perPage = 15);

    /**
     * Get following list
     *
     * @param int $userId
     * @param int $perPage
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function getFollowing(int $userId, int $perPage = 15);
}

