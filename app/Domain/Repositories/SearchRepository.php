<?php

namespace App\Domain\Repositories;

use App\Domain\Contracts\Repositories\SearchRepositoryInterface;
use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class SearchRepository implements SearchRepositoryInterface
{
    /**
     * Search users by query
     */
    public function searchUsers(string $query, int $perPage = 15)
    {
        $searchTerm = '%' . $query . '%';
        $queryStart = $query . '%';

        return User::where('is_active', true)
            ->where(function ($q) use ($searchTerm) {
                $q->where('username', 'like', $searchTerm)
                    ->orWhere('display_name', 'like', $searchTerm)
                    ->orWhere('bio', 'like', $searchTerm);
            })
            ->orderByRaw("
                CASE 
                    WHEN LOWER(username) LIKE LOWER(?) THEN 1
                    WHEN LOWER(display_name) LIKE LOWER(?) THEN 2
                    ELSE 3
                END
            ", [$queryStart, $queryStart])
            ->orderBy('username', 'asc')
            ->paginate($perPage);
    }

    /**
     * Search posts by query
     */
    public function searchPosts(string $query, ?int $userId = null, int $perPage = 15)
    {
        $searchTerm = '%' . $query . '%';

        $postsQuery = Post::with(['user', 'media'])
            ->withCount('likes')
            ->notDeleted()
            ->where(function ($q) use ($searchTerm) {
                $q->where('caption', 'like', $searchTerm)
                    ->orWhere('location', 'like', $searchTerm);
            });

        // If userId is provided, apply visibility filtering
        if ($userId !== null) {
            $followingIds = DB::table('follows')
                ->where('follower_id', $userId)
                ->where('status', 'active')
                ->pluck('following_id')
                ->toArray();

            $postsQuery->where(function ($q) use ($userId, $followingIds) {
                $q->where('visibility', 'public')
                    ->orWhere(function ($subQ) use ($userId, $followingIds) {
                        $subQ->where('visibility', 'followers')
                            ->whereIn('user_id', $followingIds);
                    })
                    ->orWhere(function ($subQ) use ($userId, $followingIds) {
                        $subQ->where('visibility', 'private')
                            ->whereIn('user_id', $followingIds);
                    })
                    ->orWhere('user_id', $userId);
            });
        } else {
            $postsQuery->where('visibility', 'public');
        }

        return $postsQuery
            ->withExists(['likes as is_liked' => function ($q) use ($userId) {
                if ($userId) {
                    $q->where('user_id', $userId);
                }
            }])
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }
}

