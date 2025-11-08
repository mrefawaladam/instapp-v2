<?php

namespace App\Domain\Contracts\Repositories;

use App\Models\User;

interface AuthRepositoryInterface
{
    /**
     * Find user by email or username
     *
     * @param string $identifier
     * @return User|null
     */
    public function findByEmailOrUsername(string $identifier): ?User;

    /**
     * Create a new user
     *
     * @param array $data
     * @return User
     */
    public function createUser(array $data): User;
}

