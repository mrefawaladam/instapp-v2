<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PostControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test user can create a post
     */
    public function test_user_can_create_post(): void
    {
        Storage::fake('public');
        
        $user = User::factory()->create();
        $file = UploadedFile::fake()->image('post.jpg');

        $response = $this->actingAs($user)->postJson('/api/posts/', [
            'caption' => 'Test post caption',
            'visibility' => 'public',
            'images' => [$file],
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'success',
                'message',
                'data' => [
                    'post' => [
                        'id',
                        'caption',
                        'user_id',
                        'media',
                    ],
                ],
            ]);

        $this->assertDatabaseHas('posts', [
            'user_id' => $user->id,
            'caption' => 'Test post caption',
            'visibility' => 'public',
        ]);
    }

    /**
     * Test user can create post with multiple images
     */
    public function test_user_can_create_post_with_multiple_images(): void
    {
        Storage::fake('public');
        
        $user = User::factory()->create();
        $file1 = UploadedFile::fake()->image('post1.jpg');
        $file2 = UploadedFile::fake()->image('post2.jpg');

        $response = $this->actingAs($user)->postJson('/api/posts/', [
            'caption' => 'Test post with multiple images',
            'visibility' => 'public',
            'images' => [$file1, $file2],
        ]);

        $response->assertStatus(201);
        
        $post = Post::where('user_id', $user->id)->first();
        $this->assertEquals(2, $post->media()->count());
    }

    /**
     * Test user can update their own post
     */
    public function test_user_can_update_own_post(): void
    {
        $user = User::factory()->create();
        $post = Post::factory()->create([
            'user_id' => $user->id,
            'caption' => 'Original caption',
        ]);

        $response = $this->actingAs($user)->postJson("/api/posts/{$post->id}", [
            'caption' => 'Updated caption',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
            ]);

        $this->assertDatabaseHas('posts', [
            'id' => $post->id,
            'caption' => 'Updated caption',
        ]);
    }

    /**
     * Test user cannot update other user's post
     */
    public function test_user_cannot_update_other_user_post(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $post = Post::factory()->create([
            'user_id' => $owner->id,
        ]);

        $response = $this->actingAs($otherUser)->postJson("/api/posts/{$post->id}", [
            'caption' => 'Unauthorized update',
        ]);

        $response->assertStatus(403);
    }

    /**
     * Test user can delete their own post
     */
    public function test_user_can_delete_own_post(): void
    {
        $user = User::factory()->create();
        $post = Post::factory()->create([
            'user_id' => $user->id,
        ]);

        $response = $this->actingAs($user)->deleteJson("/api/posts/{$post->id}");

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
            ]);

        $this->assertDatabaseHas('posts', [
            'id' => $post->id,
            'is_deleted' => true,
        ]);
    }

    /**
     * Test user cannot delete other user's post
     */
    public function test_user_cannot_delete_other_user_post(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $post = Post::factory()->create([
            'user_id' => $owner->id,
        ]);

        $response = $this->actingAs($otherUser)->deleteJson("/api/posts/{$post->id}");

        $response->assertStatus(403);
    }

    /**
     * Test authenticated user can get feed
     */
    public function test_authenticated_user_can_get_feed(): void
    {
        $user = User::factory()->create();
        Post::factory()->count(5)->create();

        $response = $this->actingAs($user)->getJson('/api/posts/feed');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data' => [
                    'posts',
                    'pagination',
                ],
            ]);
    }

    /**
     * Test user can get posts by user ID
     */
    public function test_user_can_get_posts_by_user_id(): void
    {
        $user = User::factory()->create();
        Post::factory()->count(3)->create([
            'user_id' => $user->id,
        ]);

        $response = $this->getJson("/api/posts/user/{$user->id}");

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data' => [
                    'posts',
                    'pagination',
                ],
            ]);
    }
}

