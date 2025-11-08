<?php

namespace App\Domain\Contracts\Services;

use App\Models\User;

interface AuthServiceInterface extends BaseServiceInterface
{
    /**
     * Register a new user
     *
     * @param array $data
     * @return User
     */
    public function register(array $data): User;

    /**
     * Authenticate user and return token
     *
     * @param string $identifier
     * @param string $password
     * @return array|null
     */
    public function login(string $identifier, string $password): ?array;

    /**
     * Logout user
     *
     * @param User $user
     * @return bool
     */
    public function logout(User $user): bool;
}

