<?php

namespace App\Domain\Repositories;

use App\Domain\Contracts\Repositories\AuthRepositoryInterface;
use App\Models\User;

class AuthRepository extends BaseRepository implements AuthRepositoryInterface
{
    /**
     * AuthRepository constructor
     *
     * @param User $model
     */
    public function __construct(User $model)
    {
        parent::__construct($model);
    }

    /**
     * Find user by email or username
     *
     * @param string $identifier
     * @return User|null
     */
    public function findByEmailOrUsername(string $identifier): ?User
    {
        return $this->model
            ->where('email', $identifier)
            ->orWhere('username', $identifier)
            ->first();
    }

    /**
     * Create a new user
     *
     * @param array $data
     * @return User
     */
    public function createUser(array $data): User
    {
        return $this->model->create($data);
    }
}

