<?php

namespace App\Domain\Repositories;

use App\Domain\Contracts\Repositories\PostRepositoryInterface;
use App\Models\Post;
use App\Models\PostMedia;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class PostRepository extends BaseRepository implements PostRepositoryInterface
{
    public function __construct(Post $model)
    {
        parent::__construct($model);
    }

    /**
     * Get posts feed for a user (with visibility filtering)
     */
    public function getFeed(int $userId, int $perPage = 15)
    {
        // Get IDs of users that the current user follows
        $followingIds = DB::table('follows')
            ->where('follower_id', $userId)
            ->where('status', 'active')
            ->pluck('following_id')
            ->toArray();

        return $this->model
            ->with(['user', 'media'])
            ->withCount('likes')
            ->withExists(['likes as is_liked' => function ($query) use ($userId) {
                $query->where('user_id', $userId);
            }])
            ->notDeleted()
            ->where(function ($query) use ($userId, $followingIds) {
                // Public posts
                $query->where('visibility', 'public')
                    // Posts from users that the current user follows (for followers visibility)
                    ->orWhere(function ($q) use ($userId, $followingIds) {
                        $q->where('visibility', 'followers')
                            ->whereIn('user_id', $followingIds);
                    })
                    // Private posts - only visible to followers
                    ->orWhere(function ($q) use ($userId, $followingIds) {
                        $q->where('visibility', 'private')
                            ->whereIn('user_id', $followingIds);
                    })
                    // User's own posts (all visibility)
                    ->orWhere('user_id', $userId);
            })
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    /**
     * Get posts by user ID
     */
    public function getByUserId(int $userId, int $perPage = 15)
    {
        return $this->model
            ->with(['user', 'media'])
            ->withCount('likes')
            ->notDeleted()
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    /**
     * Get posts by user ID for a viewer (with visibility filtering)
     */
    public function getByUserIdForViewer(int $userId, int $viewerId, int $perPage = 15)
    {
        // Get IDs of users that the viewer follows
        $followingIds = DB::table('follows')
            ->where('follower_id', $viewerId)
            ->where('status', 'active')
            ->pluck('following_id')
            ->toArray();

        $isOwner = $userId === $viewerId;
        $isFollowing = in_array($userId, $followingIds);

        return $this->model
            ->with(['user', 'media'])
            ->withCount('likes')
            ->withExists(['likes as is_liked' => function ($query) use ($viewerId) {
                $query->where('user_id', $viewerId);
            }])
            ->notDeleted()
            ->where('user_id', $userId)
            ->where(function ($query) use ($isOwner, $isFollowing) {
                // Owner can see all their posts
                if ($isOwner) {
                    $query->whereRaw('1 = 1'); // Always true
                } else {
                    // Public posts
                    $query->where('visibility', 'public')
                        // Private/Followers posts: only if viewer is following
                        ->orWhere(function ($q) use ($isFollowing) {
                            if ($isFollowing) {
                                $q->whereIn('visibility', ['followers', 'private']);
                            }
                        });
                }
            })
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    /**
     * Get post with media and user
     */
    public function findWithRelations(int $id): ?Post
    {
        return $this->model
            ->with(['user', 'media'])
            ->withCount('likes')
            ->notDeleted()
            ->find($id);
    }

    /**
     * Soft delete a post
     */
    public function softDelete(int $id): bool
    {
        $post = $this->find($id);
        
        if (!$post) {
            return false;
        }

        return $post->update(['is_deleted' => true]);
    }

    /**
     * Update post with media
     */
    public function updateWithMedia(int $id, array $data, array $mediaUrls = []): Post
    {
        return DB::transaction(function () use ($id, $data, $mediaUrls) {
            $post = $this->find($id);
            
            if (!$post) {
                throw new \Exception('Post not found');
            }

            $post->update($data);

            // Update media if provided
            if (!empty($mediaUrls)) {
                // Delete existing media
                $post->media()->delete();

                // Create new media
                foreach ($mediaUrls as $index => $url) {
                    PostMedia::create([
                        'post_id' => $post->id,
                        'url' => $url,
                        'media_type' => 'image',
                        'media_order' => $index,
                    ]);
                }
            }

            return $post->fresh(['user', 'media']);
        });
    }
}
