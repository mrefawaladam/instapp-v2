<?php

namespace App\Domain\Services;

use App\Domain\Contracts\Repositories\FollowRepositoryInterface;
use App\Domain\Contracts\Services\FollowServiceInterface;

class FollowService extends BaseService implements FollowServiceInterface
{
    /**
     * The follow repository instance
     *
     * @var FollowRepositoryInterface
     */
    protected $followRepository;

    /**
     * FollowService constructor
     *
     * @param FollowRepositoryInterface $followRepository
     */
    public function __construct(FollowRepositoryInterface $followRepository)
    {
        $this->followRepository = $followRepository;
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
        return $this->followRepository->follow($followerId, $followingId);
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
        return $this->followRepository->unfollow($followerId, $followingId);
    }

    /**
     * Check if user is following another user
     *
     * @param int $followerId
     * @param int $followingId
     * @return bool
     */
    public function isFollowing(int $followerId, int $followingId): bool
    {
        return $this->followRepository->isFollowing($followerId, $followingId);
    }

    /**
     * Get followers count
     *
     * @param int $userId
     * @return int
     */
    public function getFollowersCount(int $userId): int
    {
        return $this->followRepository->getFollowersCount($userId);
    }

    /**
     * Get following count
     *
     * @param int $userId
     * @return int
     */
    public function getFollowingCount(int $userId): int
    {
        return $this->followRepository->getFollowingCount($userId);
    }
}

