<?php

namespace App\Http\Controllers;

use App\Domain\Contracts\Services\AuthServiceInterface;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    use ApiResponse;
    /**
     * The auth service instance
     *
     * @var AuthServiceInterface
     */
    protected $authService;

    /**
     * AuthController constructor
     *
     * @param AuthServiceInterface $authService
     */
    public function __construct(AuthServiceInterface $authService)
    {
        $this->authService = $authService;
    }

    /**
     * Register a new user
     *
     * @param RegisterRequest $request
     * @return JsonResponse
     */
    public function register(RegisterRequest $request): JsonResponse
    {
        try {
            $user = $this->authService->register($request->validated());

            return $this->successResponse([
                'user' => $user,
            ], 'User registered successfully.', 201);
        } catch (\Exception $e) {
            return $this->errorResponse('Registration failed.', 500, $e->getMessage());
        }
    }

    /**
     * Login user
     *
     * @param LoginRequest $request
     * @return JsonResponse
     */
    public function login(LoginRequest $request): JsonResponse
    {
        try {
            $result = $this->authService->login(
                $request->input('identifier'),
                $request->input('password')
            );

            if (!$result) {
                return $this->errorResponse('Invalid credentials.', 401);
            }

            // Regenerate session ID for security
            $request->session()->regenerate();

            return $this->successResponse([
                'user' => $result['user'],
            ], 'Login successful.');
        } catch (\Exception $e) {
            return $this->errorResponse('Login failed.', 500, $e->getMessage());
        }
    }

    /**
     * Logout user
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function logout(Request $request): JsonResponse
    {
        try {
            $user = Auth::user();

            if (!$user) {
                return $this->errorResponse('User not authenticated.', 401);
            }

            $this->authService->logout($user);

            return $this->successResponse(null, 'Logout successful.');
        } catch (\Exception $e) {
            return $this->errorResponse('Logout failed.', 500, $e->getMessage());
        }
    }

    /**
     * Get authenticated user
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function me(Request $request): JsonResponse
    {
        try {
            $user = Auth::user();

            if (!$user) {
                return $this->errorResponse('User not authenticated.', 401);
            }

            return $this->successResponse([
                'user' => $user,
            ], 'User retrieved successfully.');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to get user.', 500, $e->getMessage());
        }
    }
}

