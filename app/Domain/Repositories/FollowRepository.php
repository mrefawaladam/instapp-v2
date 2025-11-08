<?php

namespace App\Domain\Repositories;

use App\Domain\Contracts\Repositories\FollowRepositoryInterface;
use Illuminate\Support\Facades\DB;

class FollowRepository implements FollowRepositoryInterface
{

    /**
     * Check if user is following another user
     *
     * @param int $followerId
     * @param int $followingId
     * @return bool
     */
    public function isFollowing(int $followerId, int $followingId): bool
    {
        return DB::table('follows')
            ->where('follower_id', $followerId)
            ->where('following_id', $followingId)
            ->where('status', 'active')
            ->exists();
    }

    /**
     * Follow a user
     *
     * @param int $followerId
     * @param int $followingId
     * @return bool
     */
    public function follow(int $followerId, int $followingId): bool
    {
        if ($followerId === $followingId) {
            return false;
        }

        return DB::table('follows')->updateOrInsert(
            [
                'follower_id' => $followerId,
                'following_id' => $followingId,
            ],
            [
                'status' => 'active',
                'created_at' => now(),
            ]
        );
    }

    /**
     * Unfollow a user
     *
     * @param int $followerId
     * @param int $followingId
     * @return bool
     */
    public function unfollow(int $followerId, int $followingId): bool
    {
        return DB::table('follows')
            ->where('follower_id', $followerId)
            ->where('following_id', $followingId)
            ->delete() > 0;
    }

    /**
     * Get followers count for a user
     *
     * @param int $userId
     * @return int
     */
    public function getFollowersCount(int $userId): int
    {
        return DB::table('follows')
            ->where('following_id', $userId)
            ->where('status', 'active')
            ->count();
    }

    /**
     * Get following count for a user
     *
     * @param int $userId
     * @return int
     */
    public function getFollowingCount(int $userId): int
    {
        return DB::table('follows')
            ->where('follower_id', $userId)
            ->where('status', 'active')
            ->count();
    }

    /**
     * Get followers list
     *
     * @param int $userId
     * @param int $perPage
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function getFollowers(int $userId, int $perPage = 15)
    {
        return DB::table('follows')
            ->join('users', 'follows.follower_id', '=', 'users.id')
            ->where('follows.following_id', $userId)
            ->where('follows.status', 'active')
            ->select('users.*', 'follows.created_at as followed_at')
            ->orderBy('follows.created_at', 'desc')
            ->paginate($perPage);
    }

    /**
     * Get following list
     *
     * @param int $userId
     * @param int $perPage
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function getFollowing(int $userId, int $perPage = 15)
    {
        return DB::table('follows')
            ->join('users', 'follows.following_id', '=', 'users.id')
            ->where('follows.follower_id', $userId)
            ->where('follows.status', 'active')
            ->select('users.*', 'follows.created_at as followed_at')
            ->orderBy('follows.created_at', 'desc')
            ->paginate($perPage);
    }
}

