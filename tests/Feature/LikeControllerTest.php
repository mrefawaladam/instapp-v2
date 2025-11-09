<?php

namespace Tests\Feature;

use App\Models\Like;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LikeControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test user can like a post
     */
    public function test_user_can_like_post(): void
    {
        $user = User::factory()->create();
        $post = Post::factory()->create();

        $response = $this->actingAs($user)->postJson("/api/likes/posts/{$post->id}");

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data' => [
                    'is_liked',
                    'likes_count',
                ],
            ])
            ->assertJson([
                'data' => [
                    'is_liked' => true,
                    'likes_count' => 1,
                ],
            ]);

        $this->assertDatabaseHas('likes', [
            'user_id' => $user->id,
            'post_id' => $post->id,
        ]);
    }

    /**
     * Test user can unlike a post
     */
    public function test_user_can_unlike_post(): void
    {
        $user = User::factory()->create();
        $post = Post::factory()->create();
        
        // First like
        Like::create([
            'user_id' => $user->id,
            'post_id' => $post->id,
            'created_at' => now(),
        ]);

        // Then unlike
        $response = $this->actingAs($user)->postJson("/api/likes/posts/{$post->id}");

        $response->assertStatus(200)
            ->assertJson([
                'data' => [
                    'is_liked' => false,
                    'likes_count' => 0,
                ],
            ]);

        $this->assertDatabaseMissing('likes', [
            'user_id' => $user->id,
            'post_id' => $post->id,
        ]);
    }

    /**
     * Test user cannot like same post twice
     */
    public function test_user_cannot_like_same_post_twice(): void
    {
        $user = User::factory()->create();
        $post = Post::factory()->create();
        
        // First like
        Like::create([
            'user_id' => $user->id,
            'post_id' => $post->id,
            'created_at' => now(),
        ]);

        // Try to like again (should toggle to unlike)
        $response = $this->actingAs($user)->postJson("/api/likes/posts/{$post->id}");

        $response->assertStatus(200)
            ->assertJson([
                'data' => [
                    'is_liked' => false,
                ],
            ]);

        // Should only have one like record (which will be deleted)
        $this->assertEquals(0, Like::where('post_id', $post->id)->count());
    }

    /**
     * Test user can get likes count
     */
    public function test_user_can_get_likes_count(): void
    {
        $post = Post::factory()->create();
        $users = User::factory()->count(5)->create();

        foreach ($users as $user) {
            Like::create([
                'user_id' => $user->id,
                'post_id' => $post->id,
                'created_at' => now(),
            ]);
        }

        $response = $this->getJson("/api/likes/posts/{$post->id}");

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [
                    'likes_count' => 5,
                ],
            ]);
    }

    /**
     * Test unauthenticated user cannot like post
     */
    public function test_unauthenticated_user_cannot_like_post(): void
    {
        $post = Post::factory()->create();

        $response = $this->postJson("/api/likes/posts/{$post->id}");

        $response->assertStatus(401);
    }
}

