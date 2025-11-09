<?php

namespace Tests\Feature;

use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CommentControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test user can create a comment
     */
    public function test_user_can_create_comment(): void
    {
        $user = User::factory()->create();
        $post = Post::factory()->create();

        $response = $this->actingAs($user)->postJson("/api/comments/posts/{$post->id}", [
            'content' => 'Test comment',
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'success',
                'message',
                'data' => [
                    'comment' => [
                        'id',
                        'content',
                        'user_id',
                        'post_id',
                    ],
                ],
            ]);

        $this->assertDatabaseHas('comments', [
            'user_id' => $user->id,
            'post_id' => $post->id,
            'content' => 'Test comment',
        ]);
    }

    /**
     * Test user can create nested comment (reply)
     */
    public function test_user_can_create_nested_comment(): void
    {
        $user = User::factory()->create();
        $post = Post::factory()->create();
        $parentComment = Comment::factory()->create([
            'post_id' => $post->id,
        ]);

        $response = $this->actingAs($user)->postJson("/api/comments/posts/{$post->id}", [
            'content' => 'Reply comment',
            'parent_comment_id' => $parentComment->id,
        ]);

        $response->assertStatus(201);

        $this->assertDatabaseHas('comments', [
            'post_id' => $post->id,
            'parent_comment_id' => $parentComment->id,
            'content' => 'Reply comment',
        ]);
    }

    /**
     * Test user can update their own comment
     */
    public function test_user_can_update_own_comment(): void
    {
        $user = User::factory()->create();
        $comment = Comment::factory()->create([
            'user_id' => $user->id,
            'content' => 'Original comment',
        ]);

        $response = $this->actingAs($user)->postJson("/api/comments/{$comment->id}", [
            'content' => 'Updated comment',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
            ]);

        $this->assertDatabaseHas('comments', [
            'id' => $comment->id,
            'content' => 'Updated comment',
        ]);
    }

    /**
     * Test user cannot update other user's comment
     */
    public function test_user_cannot_update_other_user_comment(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $comment = Comment::factory()->create([
            'user_id' => $owner->id,
        ]);

        $response = $this->actingAs($otherUser)->postJson("/api/comments/{$comment->id}", [
            'content' => 'Unauthorized update',
        ]);

        $response->assertStatus(403);
    }

    /**
     * Test user can delete their own comment
     */
    public function test_user_can_delete_own_comment(): void
    {
        $user = User::factory()->create();
        $comment = Comment::factory()->create([
            'user_id' => $user->id,
        ]);

        $response = $this->actingAs($user)->deleteJson("/api/comments/{$comment->id}");

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
            ]);

        $this->assertDatabaseHas('comments', [
            'id' => $comment->id,
            'is_deleted' => true,
        ]);
    }

    /**
     * Test user cannot delete other user's comment
     */
    public function test_user_cannot_delete_other_user_comment(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $comment = Comment::factory()->create([
            'user_id' => $owner->id,
        ]);

        $response = $this->actingAs($otherUser)->deleteJson("/api/comments/{$comment->id}");

        $response->assertStatus(403);
    }

    /**
     * Test user can get comments for a post
     */
    public function test_user_can_get_comments_for_post(): void
    {
        $post = Post::factory()->create();
        Comment::factory()->count(3)->create([
            'post_id' => $post->id,
        ]);

        $response = $this->getJson("/api/comments/posts/{$post->id}");

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data' => [
                    'comments',
                ],
            ]);
    }
}

