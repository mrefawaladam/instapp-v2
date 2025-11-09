<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SearchControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test user can search for users
     */
    public function test_user_can_search_users(): void
    {
        User::factory()->create(['username' => 'johndoe']);
        User::factory()->create(['username' => 'janedoe']);
        User::factory()->create(['username' => 'bobsmith']);

        $response = $this->getJson('/api/search?q=john&type=users');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data' => [
                    'users',
                    'users_pagination',
                ],
            ]);

        $users = $response->json('data.users');
        $this->assertCount(1, $users);
        $this->assertEquals('johndoe', $users[0]['username']);
    }

    /**
     * Test user can search for posts
     */
    public function test_user_can_search_posts(): void
    {
        $user = User::factory()->create();
        Post::factory()->create([
            'user_id' => $user->id,
            'caption' => 'Beautiful sunset today',
        ]);
        Post::factory()->create([
            'user_id' => $user->id,
            'caption' => 'Amazing food',
        ]);

        $response = $this->actingAs($user)->getJson('/api/search?q=sunset&type=posts');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data' => [
                    'posts',
                    'posts_pagination',
                ],
            ]);

        $posts = $response->json('data.posts');
        $this->assertGreaterThan(0, count($posts));
        $this->assertStringContainsString('sunset', strtolower($posts[0]['caption']));
    }

    /**
     * Test user can search all (users and posts)
     */
    public function test_user_can_search_all(): void
    {
        $user = User::factory()->create(['username' => 'testuser']);
        Post::factory()->create([
            'user_id' => $user->id,
            'caption' => 'Test post',
        ]);

        $response = $this->actingAs($user)->getJson('/api/search?q=test&type=all');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data' => [
                    'users',
                    'posts',
                ],
            ]);
    }

    /**
     * Test search returns empty for non-existent query
     */
    public function test_search_returns_empty_for_non_existent_query(): void
    {
        $response = $this->getJson('/api/search?q=nonexistent12345&type=all');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
            ]);

        $users = $response->json('data.users') ?? [];
        $posts = $response->json('data.posts') ?? [];
        
        $this->assertEmpty($users);
        $this->assertEmpty($posts);
    }

    /**
     * Test search respects post visibility
     */
    public function test_search_respects_post_visibility(): void
    {
        $owner = User::factory()->create();
        $viewer = User::factory()->create();
        
        // Create private post
        Post::factory()->create([
            'user_id' => $owner->id,
            'caption' => 'Private post',
            'visibility' => 'private',
        ]);

        // Viewer should not see private post
        $response = $this->actingAs($viewer)->getJson('/api/search?q=private&type=posts');

        $posts = $response->json('data.posts') ?? [];
        $this->assertEmpty($posts);
    }
}

