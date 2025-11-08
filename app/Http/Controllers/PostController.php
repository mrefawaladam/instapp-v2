<?php

namespace App\Http\Controllers;

use App\Domain\Contracts\Services\PostServiceInterface;
use App\Http\Requests\CreatePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Http\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    use ApiResponse;

    protected $postService;

    public function __construct(PostServiceInterface $postService)
    {
        $this->postService = $postService;
    }

    /**
     * Get posts feed
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function feed(Request $request): JsonResponse
    {
        try {
            $user = Auth::user();

            if (!$user) {
                return $this->errorResponse('User not authenticated.', 401);
            }

            $perPage = $request->input('per_page', 15);
            $posts = $this->postService->getFeed($user->id, $perPage);

            return $this->successResponse([
                'posts' => $posts->items(),
                'pagination' => [
                    'current_page' => $posts->currentPage(),
                    'last_page' => $posts->lastPage(),
                    'per_page' => $posts->perPage(),
                    'total' => $posts->total(),
                ],
            ], 'Feed retrieved successfully.');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve feed.', 500, $e->getMessage());
        }
    }

    /**
     * Get posts by user ID
     *
     * @param Request $request
     * @param int $userId
     * @return JsonResponse
     */
    public function getByUserId(Request $request, int $userId): JsonResponse
    {
        try {
            $viewer = Auth::user();
            $viewerId = $viewer ? $viewer->id : null;
            $perPage = $request->input('per_page', 15);

            // Use visibility-aware method if viewer is logged in
            if ($viewerId !== null) {
                $posts = $this->postService->getByUserIdForViewer($userId, $viewerId, $perPage);
            } else {
                // For non-authenticated users, only show public posts
                $posts = $this->postService->getByUserId($userId, $perPage);
                // Filter to only public posts
                $posts->setCollection(
                    $posts->getCollection()->filter(function ($post) {
                        return $post->visibility === 'public';
                    })
                );
            }

            return $this->successResponse([
                'posts' => $posts->items(),
                'pagination' => [
                    'current_page' => $posts->currentPage(),
                    'last_page' => $posts->lastPage(),
                    'per_page' => $posts->perPage(),
                    'total' => $posts->total(),
                ],
            ], 'Posts retrieved successfully.');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve posts.', 500, $e->getMessage());
        }
    }

    /**
     * Get post by ID
     *
     * @param int $id
     * @return JsonResponse
     */
    public function show(int $id): JsonResponse
    {
        try {
            $user = Auth::user();
            $userId = $user ? $user->id : null;

            $post = $this->postService->getPostById($id, $userId);

            if (!$post) {
                return $this->errorResponse('Post not found or not accessible.', 404);
            }

            return $this->successResponse([
                'post' => $post,
            ], 'Post retrieved successfully.');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to retrieve post.', 500, $e->getMessage());
        }
    }

    /**
     * Create a new post
     *
     * @param CreatePostRequest $request
     * @return JsonResponse
     */
    public function store(CreatePostRequest $request): JsonResponse
    {
        try {
            $user = Auth::user();

            if (!$user) {
                return $this->errorResponse('User not authenticated.', 401);
            }

            $data = $request->only(['caption', 'visibility', 'location']);
            // Handle array of images: images[0], images[1], etc.
            $images = [];
            $allFiles = $request->allFiles();
            foreach ($allFiles as $key => $file) {
                if (preg_match('/^images\[(\d+)\]$/', $key, $matches)) {
                    $images[] = $file;
                } elseif ($key === 'images' && is_array($file)) {
                    $images = array_merge($images, $file);
                }
            }

            $post = $this->postService->createPost($user->id, $data, $images);

            return $this->successResponse([
                'post' => $post,
            ], 'Post created successfully.', 201);
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to create post.', 500, $e->getMessage());
        }
    }

    /**
     * Update a post
     *
     * @param UpdatePostRequest $request
     * @param int $id
     * @return JsonResponse
     */
    public function update(UpdatePostRequest $request, int $id): JsonResponse
    {
        try {
            $user = Auth::user();

            if (!$user) {
                return $this->errorResponse('User not authenticated.', 401);
            }

            $data = $request->only(['caption', 'visibility', 'location']);
            // Handle array of images: images[0], images[1], etc.
            $images = [];
            $allFiles = $request->allFiles();
            foreach ($allFiles as $key => $file) {
                if (preg_match('/^images\[(\d+)\]$/', $key, $matches)) {
                    $images[] = $file;
                } elseif ($key === 'images' && is_array($file)) {
                    $images = array_merge($images, $file);
                }
            }

            // Remove null values
            $data = array_filter($data, function ($value) {
                return $value !== null;
            });

            $post = $this->postService->updatePost($id, $user->id, $data, $images);

            return $this->successResponse([
                'post' => $post,
            ], 'Post updated successfully.');
        } catch (\Exception $e) {
            if (str_contains($e->getMessage(), 'unauthorized') || str_contains($e->getMessage(), 'not found')) {
                return $this->errorResponse('Post not found or you do not have permission to edit this post.', 403);
            }
            return $this->errorResponse('Failed to update post.', 500, $e->getMessage());
        }
    }

    /**
     * Delete a post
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

            $deleted = $this->postService->deletePost($id, $user->id);

            if (!$deleted) {
                return $this->errorResponse('Post not found or you do not have permission to delete this post.', 403);
            }

            return $this->successResponse(null, 'Post deleted successfully.');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to delete post.', 500, $e->getMessage());
        }
    }
}

