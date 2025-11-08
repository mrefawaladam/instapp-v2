<?php

namespace App\Domain\Services;

use App\Domain\Contracts\Repositories\SearchRepositoryInterface;
use App\Domain\Contracts\Services\SearchServiceInterface;

class SearchService extends BaseService implements SearchServiceInterface
{
    protected $searchRepository;

    public function __construct(SearchRepositoryInterface $searchRepository)
    {
        $this->searchRepository = $searchRepository;
    }

    /**
     * Search users by query
     */
    public function searchUsers(string $query, int $perPage = 15)
    {
        return $this->searchRepository->searchUsers($query, $perPage);
    }

    /**
     * Search posts by query
     */
    public function searchPosts(string $query, ?int $userId = null, int $perPage = 15)
    {
        return $this->searchRepository->searchPosts($query, $userId, $perPage);
    }
}

