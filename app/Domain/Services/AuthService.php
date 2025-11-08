<?php

namespace App\Domain\Services;

use App\Domain\Contracts\Repositories\AuthRepositoryInterface;
use App\Domain\Contracts\Services\AuthServiceInterface;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthService extends BaseService implements AuthServiceInterface
{
    /**
     * The auth repository instance
     *
     * @var AuthRepositoryInterface
     */
    protected $authRepository;

    /**
     * AuthService constructor
     *
     * @param AuthRepositoryInterface $authRepository
     */
    public function __construct(AuthRepositoryInterface $authRepository)
    {
        $this->authRepository = $authRepository;
    }

    /**
     * Register a new user
     *
     * @param array $data
     * @return User
     */
    public function register(array $data): User
    {
        // Hash password
        $data['password'] = Hash::make($data['password']);

        return $this->authRepository->createUser($data);
    }

    /**
     * Authenticate user and return token
     *
     * @param string $identifier
     * @param string $password
     * @return array|null
     */
    public function login(string $identifier, string $password): ?array
    {
        $user = $this->authRepository->findByEmailOrUsername($identifier);

        if (!$user || !Hash::check($password, $user->password)) {
            return null;
        }

        // Check if user is active
        if (!$user->is_active) {
            return null;
        }

        // Create session
        Auth::login($user);

        return [
            'user' => $user,
        ];
    }

    /**
     * Logout user
     *
     * @param User $user
     * @return bool
     */
    public function logout(User $user): bool
    {
        // Logout session
        Auth::logout();

        // Invalidate session
        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return true;
    }
}

