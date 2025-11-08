<?php

namespace App\Domain\Contracts\Repositories;

use App\Models\Comment;

interface CommentRepositoryInterface extends BaseRepositoryInterface
{
    /**
     * Get comments for a post
     *
     * @param int $postId
     * @param bool $includeReplies
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getByPostId(int $postId, bool $includeReplies = true);

    /**
     * Get top-level comments for a post
     *
     * @param int $postId
     * @param int $perPage
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function getTopLevelByPostId(int $postId, int $perPage = 15);

    /**
     * Get replies to a comment
     *
     * @param int $commentId
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getReplies(int $commentId);

    /**
     * Soft delete a comment
     *
     * @param int $id
     * @return bool
     */
    public function softDelete(int $id): bool;

    /**
     * Get comment with relations
     *
     * @param int $id
     * @return Comment|null
     */
    public function findWithRelations(int $id): ?Comment;
}

