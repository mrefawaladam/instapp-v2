<?php

namespace App\Domain\Services;

use App\Domain\Contracts\Repositories\PostRepositoryInterface;
use App\Domain\Contracts\Services\PostServiceInterface;
use App\Models\Post;
use App\Models\PostMedia;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PostService extends BaseService implements PostServiceInterface
{
    protected $postRepository;

    public function __construct(PostRepositoryInterface $postRepository)
    {
        $this->postRepository = $postRepository;
    }

    /**
     * Create a new post with media
     */
    public function createPost(int $userId, array $data, array $mediaFiles = []): Post
    {
        return DB::transaction(function () use ($userId, $data, $mediaFiles) {
            // Create post
            $postData = array_merge($data, ['user_id' => $userId]);
            $post = $this->postRepository->create($postData);

            // Handle media uploads
            if (!empty($mediaFiles)) {
                $mediaUrls = [];
                foreach ($mediaFiles as $index => $file) {
                    if ($file && $file->isValid()) {
                        $path = $file->store('posts', 'public');
                        $mediaUrls[] = [
                            'url' => '/storage/' . $path,
                            'media_type' => 'image',
                            'media_order' => $index,
                        ];
                    }
                }

                // Create post media records
                foreach ($mediaUrls as $media) {
                    PostMedia::create([
                        'post_id' => $post->id,
                        'url' => $media['url'],
                        'media_type' => $media['media_type'],
                        'media_order' => $media['media_order'],
                    ]);
                }
            }

            return $post->fresh(['user', 'media']);
        });
    }

    /**
     * Update a post
     */
    public function updatePost(int $postId, int $userId, array $data, array $mediaFiles = []): Post
    {
        $post = $this->postRepository->find($postId);

        if (!$post || $post->user_id !== $userId) {
            throw new \Exception('Post not found or unauthorized');
        }

        return DB::transaction(function () use ($post, $data, $mediaFiles) {
            // Update post data
            $post->update($data);

            // Handle media uploads if provided
            if (!empty($mediaFiles)) {
                // Delete old media files
                foreach ($post->media as $media) {
                    if (strpos($media->url, '/storage/') === 0) {
                        $oldPath = str_replace('/storage/', '', $media->url);
                        if (Storage::disk('public')->exists($oldPath)) {
                            Storage::disk('public')->delete($oldPath);
                        }
                    }
                }

                // Delete old media records
                $post->media()->delete();

                // Upload new media
                foreach ($mediaFiles as $index => $file) {
                    if ($file && $file->isValid()) {
                        $path = $file->store('posts', 'public');
                        PostMedia::create([
                            'post_id' => $post->id,
                            'url' => '/storage/' . $path,
                            'media_type' => 'image',
                            'media_order' => $index,
                        ]);
                    }
                }
            }

            return $post->fresh(['user', 'media']);
        });
    }

    /**
     * Delete a post (soft delete)
     */
    public function deletePost(int $postId, int $userId): bool
    {
        $post = $this->postRepository->find($postId);

        if (!$post || $post->user_id !== $userId) {
            return false;
        }

        return $this->postRepository->softDelete($postId);
    }

    /**
     * Get feed for a user
     */
    public function getFeed(int $userId, int $perPage = 15)
    {
        return $this->postRepository->getFeed($userId, $perPage);
    }

    /**
     * Get posts by user ID
     */
    public function getByUserId(int $userId, int $perPage = 15)
    {
        return $this->postRepository->getByUserId($userId, $perPage);
    }

    /**
     * Get posts by user ID for a viewer (with visibility filtering)
     */
    public function getByUserIdForViewer(int $userId, int $viewerId, int $perPage = 15)
    {
        return $this->postRepository->getByUserIdForViewer($userId, $viewerId, $perPage);
    }

    /**
     * Get post by ID
     */
    public function getPostById(int $postId, ?int $userId = null): ?Post
    {
        $post = $this->postRepository->findWithRelations($postId);

        if (!$post) {
            return null;
        }

        // Check visibility if userId is provided
        if ($userId !== null) {
            $isOwner = $post->user_id === $userId;
            $isPublic = $post->visibility === 'public';
            $isFollower = false;

            // Check if user is following the post owner
            if (!$isOwner) {
                $isFollower = DB::table('follows')
                    ->where('follower_id', $userId)
                    ->where('following_id', $post->user_id)
                    ->where('status', 'active')
                    ->exists();
            }

            // Visibility rules:
            // - public: everyone can see
            // - followers: only followers can see
            // - private: only followers can see (same as followers)
            if (!$isOwner) {
                if ($isPublic) {
                    // Public posts are visible to everyone
                } elseif ($post->visibility === 'followers' || $post->visibility === 'private') {
                    // Followers/Private posts: only followers can see
                    if (!$isFollower) {
                        return null; // Not authorized to view
                    }
                }
            }
        }

        return $post;
    }
}

