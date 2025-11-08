<?php

namespace App\Domain\Contracts\Services;

use App\Models\Post;

interface PostServiceInterface extends BaseServiceInterface
{
    /**
     * Create a new post with media
     *
     * @param int $userId
     * @param array $data
     * @param array $mediaFiles
     * @return Post
     */
    public function createPost(int $userId, array $data, array $mediaFiles = []): Post;

    /**
     * Update a post
     *
     * @param int $postId
     * @param int $userId
     * @param array $data
     * @param array $mediaFiles
     * @return Post
     */
    public function updatePost(int $postId, int $userId, array $data, array $mediaFiles = []): Post;

    /**
     * Delete a post (soft delete)
     *
     * @param int $postId
     * @param int $userId
     * @return bool
     */
    public function deletePost(int $postId, int $userId): bool;

    /**
     * Get feed for a user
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
     * Get post by ID
     *
     * @param int $postId
     * @param int|null $userId
     * @return Post|null
     */
    public function getPostById(int $postId, ?int $userId = null): ?Post;
}

