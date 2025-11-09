<?php

namespace Tests\Unit\Services;

use App\Domain\Contracts\Repositories\AuthRepositoryInterface;
use App\Domain\Services\AuthService;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthServiceTest extends TestCase
{
    use RefreshDatabase;

    protected $authService;
    protected $authRepository;

    protected function setUp(): void
    {
        parent::setUp();
        $this->authRepository = app(AuthRepositoryInterface::class);
        $this->authService = app(\App\Domain\Contracts\Services\AuthServiceInterface::class);
    }

    /**
     * Test user can be registered
     */
    public function test_user_can_be_registered(): void
    {
        $userData = [
            'username' => 'testuser',
            'email' => 'test@example.com',
            'password' => 'password123',
        ];

        $user = $this->authService->register($userData);

        $this->assertInstanceOf(User::class, $user);
        $this->assertEquals('testuser', $user->username);
        $this->assertEquals('test@example.com', $user->email);
        $this->assertTrue(Hash::check('password123', $user->password));
    }

    /**
     * Test user can login with correct credentials
     */
    public function test_user_can_login_with_correct_credentials(): void
    {
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => Hash::make('password123'),
        ]);

        $result = $this->authService->login('test@example.com', 'password123');

        $this->assertNotNull($result);
        $this->assertIsArray($result);
        $this->assertArrayHasKey('user', $result);
        $this->assertInstanceOf(User::class, $result['user']);
        $this->assertEquals($user->id, $result['user']->id);
    }

    /**
     * Test user cannot login with wrong credentials
     */
    public function test_user_cannot_login_with_wrong_credentials(): void
    {
        User::factory()->create([
            'email' => 'test@example.com',
            'password' => Hash::make('password123'),
        ]);

        $result = $this->authService->login('test@example.com', 'wrongpassword');

        $this->assertNull($result);
    }
}

