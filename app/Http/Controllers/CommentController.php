<?php

namespace App\Http\Controllers;

use App\Domain\Contracts\Services\CommentServiceInterface;
use App\Http\Requests\CreateCommentRequest;
use App\Http\Requests\UpdateCommentRequest;
use App\Http\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    use ApiResponse;

    protected $commentService;

    public function __construct(CommentServiceInterface $commentService)
    {
        $this->commentService = $commentService;
    }

    /**
     * Get comments for a post
     *
     * @param int $postId
     * @return JsonResponse
     */
    public function getByPostId(int $postId): JsonResponse
    {
        try {
            $comments = $this->commentService->getCommentsByPostId($postId, true);

            return $this->successResponse([
                'comments' => $comments,
            ], 'Comments retrieved successfully.');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve comments.', 500, $e->getMessage());
        }
    }

    /**
     * Create a new comment
     *
     * @param CreateCommentRequest $request
     * @param int $postId
     * @return JsonResponse
     */
    public function store(CreateCommentRequest $request, int $postId): JsonResponse
    {
        try {
            $user = Auth::user();

            if (!$user) {
                return $this->errorResponse('User not authenticated.', 401);
            }

            $comment = $this->commentService->createComment(
                $user->id,
                $postId,
                $request->input('content'),
                $request->input('parent_comment_id')
            );

            // Load relations
            $comment->load(['user', 'replies.user']);

            return $this->successResponse([
                'comment' => $comment,
            ], 'Comment created successfully.', 201);
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to create comment.', 500, $e->getMessage());
        }
    }

    /**
     * Update a comment
     *
     * @param UpdateCommentRequest $request
     * @param int $id
     * @return JsonResponse
     */
    public function update(UpdateCommentRequest $request, int $id): JsonResponse
    {
        try {
            $user = Auth::user();

            if (!$user) {
                return $this->errorResponse('User not authenticated.', 401);
            }

            $comment = $this->commentService->updateComment(
                $id,
                $user->id,
                $request->input('content')
            );

            return $this->successResponse([
                'comment' => $comment,
            ], 'Comment updated successfully.');
        } catch (\Exception $e) {
            if (str_contains($e->getMessage(), 'unauthorized') || str_contains($e->getMessage(), 'not found')) {
                return $this->errorResponse('Comment not found or you do not have permission to edit this comment.', 403);
            }
            return $this->errorResponse('Failed to update comment.', 500, $e->getMessage());
        }
    }

    /**
     * Delete a comment
     *
     * @param int $id
     * @return JsonResponse
     */
    public function destroy(int $id): JsonResponse
    {
        try {
            $user = Auth::user();

            if (!$user) {
                return $this->errorResponse('User not authenticated.', 401);
            }

            $deleted = $this->commentService->deleteComment($id, $user->id);

            if (!$deleted) {
                return $this->errorResponse('Comment not found or you do not have permission to delete this comment.', 403);
            }

            return $this->successResponse(null, 'Comment deleted successfully.');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to delete comment.', 500, $e->getMessage());
        }
    }
}

