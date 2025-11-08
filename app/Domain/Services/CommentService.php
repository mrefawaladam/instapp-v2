<?php

namespace App\Domain\Services;

use App\Domain\Contracts\Repositories\CommentRepositoryInterface;
use App\Domain\Contracts\Services\CommentServiceInterface;
use App\Models\Comment;

class CommentService extends BaseService implements CommentServiceInterface
{
    protected $commentRepository;

    public function __construct(CommentRepositoryInterface $commentRepository)
    {
        $this->commentRepository = $commentRepository;
    }

    /**
     * Create a new comment
     */
    public function createComment(int $userId, int $postId, string $content, ?int $parentCommentId = null): Comment
    {
        $data = [
            'user_id' => $userId,
            'post_id' => $postId,
            'content' => $content,
            'parent_comment_id' => $parentCommentId,
        ];

        return $this->commentRepository->create($data);
    }

    /**
     * Update a comment
     */
    public function updateComment(int $commentId, int $userId, string $content): Comment
    {
        $comment = $this->commentRepository->find($commentId);

        if (!$comment || $comment->user_id !== $userId) {
            throw new \Exception('Comment not found or unauthorized');
        }

        $comment->update(['content' => $content]);

        return $comment->fresh(['user']);
    }

    /**
     * Delete a comment (soft delete)
     */
    public function deleteComment(int $commentId, int $userId): bool
    {
        $comment = $this->commentRepository->find($commentId);

        if (!$comment || $comment->user_id !== $userId) {
            return false;
        }

        return $this->commentRepository->softDelete($commentId);
    }

    /**
     * Get comments for a post
     */
    public function getCommentsByPostId(int $postId, bool $includeReplies = true)
    {
        return $this->commentRepository->getByPostId($postId, $includeReplies);
    }

    /**
     * Get top-level comments for a post
     */
    public function getTopLevelCommentsByPostId(int $postId, int $perPage = 15)
    {
        return $this->commentRepository->getTopLevelByPostId($postId, $perPage);
    }
}

