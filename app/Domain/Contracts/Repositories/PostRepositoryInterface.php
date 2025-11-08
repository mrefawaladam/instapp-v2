<?php

namespace App\Domain\Contracts\Repositories;

use App\Models\Post;

interface PostRepositoryInterface extends BaseRepositoryInterface
{
    /**
     * Get posts feed for a user (with visibility filtering)
     *
     * @param int $userId
     * @param int $perPage
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function getFeed(int $userId, int $perPage = 15);

    /**
     * Get posts by user ID
     *
     * @param int $userId
     * @param int $perPage
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function getByUserId(int $userId, int $perPage = 15);

    /**
     * Get posts by user ID for a viewer (with visibility filtering)
     *
     * @param int $userId
     * @param int $viewerId
     * @param int $perPage
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function getByUserIdForViewer(int $userId, int $viewerId, int $perPage = 15);

    /**
     * Get post with media and user
     *
     * @param int $id
     * @return Post|null
     */
    public function findWithRelations(int $id): ?Post;

    /**
     * Soft delete a post
     *
     * @param int $id
     * @return bool
     */
    public function softDelete(int $id): bool;

    /**
     * Update post with media
     *
     * @param int $id
     * @param array $data
     * @param array $mediaUrls
     * @return Post
     */
    public function updateWithMedia(int $id, array $data, array $mediaUrls = []): Post;
}

