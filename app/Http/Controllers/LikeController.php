<?php

namespace App\Http\Controllers;

use App\Domain\Contracts\Services\LikeServiceInterface;
use App\Http\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class LikeController extends Controller
{
    use ApiResponse;

    protected $likeService;

    public function __construct(LikeServiceInterface $likeService)
    {
        $this->likeService = $likeService;
    }

    /**
     * Toggle like on a post
     *
     * @param int $postId
     * @return JsonResponse
     */
    public function toggle(int $postId): JsonResponse
    {
        try {
            $user = Auth::user();

            if (!$user) {
                return $this->errorResponse('User not authenticated.', 401);
            }

            $result = $this->likeService->toggleLike($user->id, $postId);

            return $this->successResponse([
                'is_liked' => $result['is_liked'],
                'likes_count' => $result['likes_count'],
            ], $result['is_liked'] ? 'Post liked successfully.' : 'Post unliked successfully.');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to toggle like.', 500, $e->getMessage());
        }
    }

    /**
     * Get likes count for a post
     *
     * @param int $postId
     * @return JsonResponse
     */
    public function count(int $postId): JsonResponse
    {
        try {
            $likesCount = $this->likeService->getLikesCount($postId);
            $isLiked = false;

            $user = Auth::user();
            if ($user) {
                $isLiked = $this->likeService->isLiked($user->id, $postId);
            }

            return $this->successResponse([
                'likes_count' => $likesCount,
                'is_liked' => $isLiked,
            ], 'Likes count retrieved successfully.');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to get likes count.', 500, $e->getMessage());
        }
    }
}

