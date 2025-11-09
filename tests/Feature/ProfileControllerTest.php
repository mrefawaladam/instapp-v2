<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProfileControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test user can update profile
     */
    public function test_user_can_update_profile(): void
    {
        Storage::fake('public');
        
        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson('/api/profile/', [
            'display_name' => 'Test Display Name',
            'bio' => 'Test bio',
            'username' => 'newusername',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'message',
                'data' => [
                    'user' => [
                        'id',
                        'username',
                        'display_name',
                        'bio',
                    ],
                ],
            ]);

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'display_name' => 'Test Display Name',
            'bio' => 'Test bio',
        ]);
    }

    /**
     * Test user can update profile with avatar
     */
    public function test_user_can_update_profile_with_avatar(): void
    {
        Storage::fake('public');
        
        $user = User::factory()->create();
        $file = UploadedFile::fake()->image('avatar.jpg');

        $response = $this->actingAs($user)->postJson('/api/profile/', [
            'avatar' => $file,
            'display_name' => 'Test User',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data' => [
                    'user' => [
                        'avatar_url',
                    ],
                ],
            ]);

        $this->assertNotNull($response->json('data.user.avatar_url'));
    }

    /**
     * Test user can view other user profile
     */
    public function test_user_can_view_other_user_profile(): void
    {
        $user = User::factory()->create([
            'username' => 'testuser',
        ]);

        $response = $this->getJson("/api/profile/{$user->username}");

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data' => [
                    'user' => [
                        'id',
                        'username',
                    ],
                    'followers_count',
                    'following_count',
                    'is_following',
                ],
            ]);
    }

    /**
     * Test user can follow another user
     */
    public function test_user_can_follow_another_user(): void
    {
        $follower = User::factory()->create();
        $following = User::factory()->create();

        $response = $this->actingAs($follower)->postJson("/api/profile/{$following->id}/follow");

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
            ]);

        $this->assertDatabaseHas('follows', [
            'follower_id' => $follower->id,
            'following_id' => $following->id,
            'status' => 'active',
        ]);
    }

    /**
     * Test user can unfollow another user
     */
    public function test_user_can_unfollow_another_user(): void
    {
        $follower = User::factory()->create();
        $following = User::factory()->create();

        // First follow
        $this->actingAs($follower)->postJson("/api/profile/{$following->id}/follow");

        // Then unfollow
        $response = $this->actingAs($follower)->deleteJson("/api/profile/{$following->id}/follow");

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
            ]);

        $this->assertDatabaseMissing('follows', [
            'follower_id' => $follower->id,
            'following_id' => $following->id,
        ]);
    }
}

