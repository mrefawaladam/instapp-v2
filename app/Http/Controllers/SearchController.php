<?php

namespace App\Http\Controllers;

use App\Domain\Contracts\Services\SearchServiceInterface;
use App\Http\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SearchController extends Controller
{
    use ApiResponse;

    protected $searchService;

    public function __construct(SearchServiceInterface $searchService)
    {
        $this->searchService = $searchService;
    }

    /**
     * Search users and posts
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function search(Request $request): JsonResponse
    {
        try {
            $query = $request->input('q', '');
            $type = $request->input('type', 'all'); // 'all', 'users', 'posts'
            $perPage = $request->input('per_page', 15);

            if (empty($query)) {
                return $this->successResponse([
                    'users' => [],
                    'posts' => [],
                ], 'Search query is empty.');
            }

            $user = Auth::user();
            $userId = $user ? $user->id : null;

            $result = [];

            if ($type === 'all' || $type === 'users') {
                $users = $this->searchService->searchUsers($query, $perPage);
                $result['users'] = $users->items();
                $result['users_pagination'] = [
                    'current_page' => $users->currentPage(),
                    'last_page' => $users->lastPage(),
                    'per_page' => $users->perPage(),
                    'total' => $users->total(),
                ];
            }

            if ($type === 'all' || $type === 'posts') {
                $posts = $this->searchService->searchPosts($query, $userId, $perPage);
                $result['posts'] = $posts->items();
                $result['posts_pagination'] = [
                    'current_page' => $posts->currentPage(),
                    'last_page' => $posts->lastPage(),
                    'per_page' => $posts->perPage(),
                    'total' => $posts->total(),
                ];
            }

            return $this->successResponse($result, 'Search results retrieved successfully.');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to perform search.', 500, $e->getMessage());
        }
    }
}

