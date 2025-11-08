<?php

namespace App\Domain\Services;

use App\Domain\Contracts\Repositories\LikeRepositoryInterface;
use App\Domain\Contracts\Services\LikeServiceInterface;

class LikeService extends BaseService implements LikeServiceInterface
{
    protected $likeRepository;

    public function __construct(LikeRepositoryInterface $likeRepository)
    {
        $this->likeRepository = $likeRepository;
    }

    /**
     * Toggle like on a post
     */
    public function toggleLike(int $userId, int $postId): array
    {
        $isLiked = $this->likeRepository->isLiked($userId, $postId);

        if ($isLiked) {
            $this->likeRepository->unlike($userId, $postId);
            $isLiked = false;
        } else {
            $this->likeRepository->like($userId, $postId);
            $isLiked = true;
        }

        $likesCount = $this->likeRepository->getLikesCount($postId);

        return [
            'is_liked' => $isLiked,
            'likes_count' => $likesCount,
        ];
    }

    /**
     * Check if user has liked a post
     */
    public function isLiked(int $userId, int $postId): bool
    {
        return $this->likeRepository->isLiked($userId, $postId);
    }

    /**
     * Get likes count for a post
     */
    public function getLikesCount(int $postId): int
    {
        return $this->likeRepository->getLikesCount($postId);
    }
}

