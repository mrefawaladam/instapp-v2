<?php

namespace App\Domain\Contracts\Services;

interface SearchServiceInterface extends BaseServiceInterface
{
    /**
     * Search users by query
     *
     * @param string $query
     * @param int $perPage
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function searchUsers(string $query, int $perPage = 15);

    /**
     * Search posts by query
     *
     * @param string $query
     * @param int|null $userId
     * @param int $perPage
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function searchPosts(string $query, ?int $userId = null, int $perPage = 15);
}

