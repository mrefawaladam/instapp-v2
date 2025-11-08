<?php

namespace App\Domain\Contracts\Services;

use App\Models\Comment;

interface CommentServiceInterface extends BaseServiceInterface
{
    /**
     * Create a new comment
     *
     * @param int $userId
     * @param int $postId
     * @param string $content
     * @param int|null $parentCommentId
     * @return Comment
     */
    public function createComment(int $userId, int $postId, string $content, ?int $parentCommentId = null): Comment;

    /**
     * Update a comment
     *
     * @param int $commentId
     * @param int $userId
     * @param string $content
     * @return Comment
     */
    public function updateComment(int $commentId, int $userId, string $content): Comment;

    /**
     * Delete a comment (soft delete)
     *
     * @param int $commentId
     * @param int $userId
     * @return bool
     */
    public function deleteComment(int $commentId, int $userId): bool;

    /**
     * Get comments for a post
     *
     * @param int $postId
     * @param bool $includeReplies
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getCommentsByPostId(int $postId, bool $includeReplies = true);

    /**
     * Get top-level comments for a post
     *
     * @param int $postId
     * @param int $perPage
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function getTopLevelCommentsByPostId(int $postId, int $perPage = 15);
}

