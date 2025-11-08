<?php

namespace App\Domain\Contracts\Services;

use App\Models\User;

interface UserServiceInterface extends BaseServiceInterface
{
    /**
     * Create a new user
     *
     * @param array $data
     * @return User
     */
    public function createUser(array $data): User;

    /**
     * Update user information
     *
     * @param int|string $id
     * @param array $data
     * @return User
     */
    public function updateUser($id, array $data): User;

    /**
     * Delete a user
     *
     * @param int|string $id
     * @return bool
     */
    public function deleteUser($id): bool;

    /**
     * Get user by ID
     *
     * @param int|string $id
     * @return User|null
     */
    public function getUserById($id): ?User;

    /**
     * Update user profile (bio, avatar, display_name)
     *
     * @param int $id
     * @param array $data
     * @return User
     */
    public function updateProfile(int $id, array $data): User;

    /**
     * Get user by username
     *
     * @param string $username
     * @return User|null
     */
    public function getUserByUsername(string $username): ?User;
}

