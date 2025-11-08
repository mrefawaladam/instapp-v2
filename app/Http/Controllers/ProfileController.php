<?php

namespace App\Http\Controllers;

use App\Domain\Contracts\Services\FollowServiceInterface;
use App\Domain\Contracts\Services\UserServiceInterface;
use App\Http\Requests\UpdateProfileRequest;
use App\Http\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    use ApiResponse;
    /**
     * The user service instance
     *
     * @var UserServiceInterface
     */
    protected $userService;

    /**
     * The follow service instance
     *
     * @var FollowServiceInterface
     */
    protected $followService;

    /**
     * ProfileController constructor
     *
     * @param UserServiceInterface $userService
     * @param FollowServiceInterface $followService
     */
    public function __construct(
        UserServiceInterface $userService,
        FollowServiceInterface $followService
    ) {
        $this->userService = $userService;
        $this->followService = $followService;
    }

    /**
     * Get user profile by username
     *
     * @param string $username
     * @return JsonResponse
     */
    public function show(string $username): JsonResponse
    {
        $user = $this->userService->getUserByUsername($username);

        if (!$user) {
            return $this->errorResponse('User not found.', 404);
        }

        $currentUser = Auth::user();
        $isFollowing = $currentUser ? $this->followService->isFollowing($currentUser->id, $user->id) : false;
        $followersCount = $this->followService->getFollowersCount($user->id);
        $followingCount = $this->followService->getFollowingCount($user->id);

        return $this->successResponse([
            'user' => $user,
            'is_following' => $isFollowing,
            'followers_count' => $followersCount,
            'following_count' => $followingCount,
        ], 'Profile retrieved successfully.');
    }

    /**
     * Update current user profile
     *
     * @param UpdateProfileRequest $request
     * @return JsonResponse
     */
    public function update(UpdateProfileRequest $request): JsonResponse
    {
        try {
            $user = Auth::user();

            if (!$user) {
                return $this->errorResponse('User not authenticated.', 401);
            }

            // Check for file upload - must check before validated()
            $avatarFile = null;
            $hasFile = $request->hasFile('avatar');
            
            // Debug: Log all request data
            Log::info('Profile update - Request method: ' . $request->method());
            Log::info('Profile update - Request content type: ' . $request->header('Content-Type'));
            Log::info('Profile update - All input keys: ' . json_encode(array_keys($request->all())));
            Log::info('Profile update - hasFile(avatar): ' . ($hasFile ? 'true' : 'false'));
            Log::info('Profile update - all files: ' . json_encode(array_keys($request->allFiles())));
            
            // Also check if file is in all() data
            if (!$hasFile && $request->has('avatar')) {
                Log::info('Profile update - avatar found in all() but not as file');
            }
            
            if ($hasFile) {
                $avatarFile = $request->file('avatar');
                Log::info('Profile update - avatar file: ' . ($avatarFile ? $avatarFile->getClientOriginalName() : 'null'));
                Log::info('Profile update - avatar isValid: ' . ($avatarFile && $avatarFile->isValid() ? 'true' : 'false'));
            }

            // Get validated data (excluding file)
            $data = $request->validated();
            Log::info('Profile update - validated data keys: ' . json_encode(array_keys($data)));

            // Handle avatar file upload
            if ($avatarFile && $avatarFile->isValid()) {
                try {
                    // Delete old avatar if exists
                    if ($user->avatar_url && strpos($user->avatar_url, '/storage/') === 0) {
                        $oldPath = str_replace('/storage/', '', $user->avatar_url);
                        if (Storage::disk('public')->exists($oldPath)) {
                            Storage::disk('public')->delete($oldPath);
                        }
                    }

                    // Store new avatar
                    $avatarPath = $avatarFile->store('avatars', 'public');
                    Log::info('Profile update - avatar stored at: ' . $avatarPath);
                    
                    // Ensure the path is correct
                    if ($avatarPath) {
                        $data['avatar_url'] = '/storage/' . $avatarPath;
                        Log::info('Profile update - avatar_url set to: ' . $data['avatar_url']);
                    } else {
                        Log::error('Avatar upload failed: store() returned false');
                    }
                } catch (\Exception $e) {
                    Log::error('Avatar upload error: ' . $e->getMessage());
                    Log::error('Avatar upload stack trace: ' . $e->getTraceAsString());
                    return $this->errorResponse('Failed to upload avatar.', 500, $e->getMessage());
                }
            } else {
                Log::warning('Profile update - No valid avatar file provided');
            }

            // Remove avatar from data if it's a file (already processed)
            unset($data['avatar']);

            $updatedUser = $this->userService->updateProfile($user->id, $data);

            return $this->successResponse([
                'user' => $updatedUser,
            ], 'Profile updated successfully.');
        } catch (\Exception $e) {
            Log::error('Profile update error: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            return $this->errorResponse('Failed to update profile.', 500, $e->getMessage());
        }
    }

    /**
     * Follow a user
     *
     * @param Request $request
     * @param int $userId
     * @return JsonResponse
     */
    public function follow(Request $request, int $userId): JsonResponse
    {
        try {
            $currentUser = Auth::user();

            if (!$currentUser) {
                return $this->errorResponse('User not authenticated.', 401);
            }

            if ($currentUser->id === $userId) {
                return $this->errorResponse('You cannot follow yourself.', 400);
            }

            $targetUser = $this->userService->getUserById($userId);

            if (!$targetUser) {
                return $this->errorResponse('User not found.', 404);
            }

            $this->followService->follow($currentUser->id, $userId);

            return $this->successResponse(null, 'User followed successfully.');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to follow user.', 500, $e->getMessage());
        }
    }

    /**
     * Unfollow a user
     *
     * @param Request $request
     * @param int $userId
     * @return JsonResponse
     */
    public function unfollow(Request $request, int $userId): JsonResponse
    {
        try {
            $currentUser = Auth::user();

            if (!$currentUser) {
                return $this->errorResponse('User not authenticated.', 401);
            }

            $this->followService->unfollow($currentUser->id, $userId);

            return $this->successResponse(null, 'User unfollowed successfully.');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to unfollow user.', 500, $e->getMessage());
        }
    }
}

