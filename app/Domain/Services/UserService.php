<?php

namespace App\Domain\Services;

use App\Domain\Contracts\Repositories\UserRepositoryInterface;
use App\Domain\Contracts\Services\UserServiceInterface;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserService extends BaseService implements UserServiceInterface
{
    /**
     * The user repository instance
     *
     * @var UserRepositoryInterface
     */
    protected $userRepository;

    /**
     * UserService constructor
     *
     * @param UserRepositoryInterface $userRepository
     */
    public function __construct(UserRepositoryInterface $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    /**
     * Create a new user
     *
     * @param array $data
     * @return User
     */
    public function createUser(array $data): User
    {
        // Hash password if provided
        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        return $this->userRepository->create($data);
    }

    /**
     * Update user information
     *
     * @param int|string $id
     * @param array $data
     * @return User
     */
    public function updateUser($id, array $data): User
    {
        // Hash password if provided
        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        $this->userRepository->update($id, $data);

        return $this->userRepository->find($id);
    }

    /**
     * Delete a user
     *
     * @param int|string $id
     * @return bool
     */
    public function deleteUser($id): bool
    {
        return $this->userRepository->delete($id);
    }

    /**
     * Get user by ID
     *
     * @param int|string $id
     * @return User|null
     */
    public function getUserById($id): ?User
    {
        return $this->userRepository->find($id);
    }
}

