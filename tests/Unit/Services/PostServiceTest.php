<?php

namespace Tests\Unit\Services;

use App\Domain\Contracts\Services\PostServiceInterface;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PostServiceTest extends TestCase
{
    use RefreshDatabase;

    protected $postService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->postService = app(PostServiceInterface::class);
    }

    /**
     * Test post can be created
     */
    public function test_post_can_be_created(): void
    {
        $user = User::factory()->create();
        $data = [
            'caption' => 'Test post',
            'visibility' => 'public',
        ];

        $post = $this->postService->createPost($user->id, $data);

        $this->assertInstanceOf(Post::class, $post);
        $this->assertEquals($user->id, $post->user_id);
        $this->assertEquals('Test post', $post->caption);
    }

    /**
     * Test post can be updated by owner
     */
    public function test_post_can_be_updated_by_owner(): void
    {
        $user = User::factory()->create();
        $post = Post::factory()->create(['user_id' => $user->id]);

        $data = ['caption' => 'Updated caption'];
        $updatedPost = $this->postService->updatePost($post->id, $user->id, $data);

        $this->assertEquals('Updated caption', $updatedPost->caption);
    }

    /**
     * Test post cannot be updated by non-owner
     */
    public function test_post_cannot_be_updated_by_non_owner(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $post = Post::factory()->create(['user_id' => $owner->id]);

        $this->expectException(\Exception::class);
        $this->postService->updatePost($post->id, $otherUser->id, ['caption' => 'Hacked']);
    }

    /**
     * Test post can be deleted by owner
     */
    public function test_post_can_be_deleted_by_owner(): void
    {
        $user = User::factory()->create();
        $post = Post::factory()->create(['user_id' => $user->id]);

        $result = $this->postService->deletePost($post->id, $user->id);

        $this->assertTrue($result);
        $this->assertDatabaseHas('posts', [
            'id' => $post->id,
            'is_deleted' => true,
        ]);
    }

    /**
     * Test post cannot be deleted by non-owner
     */
    public function test_post_cannot_be_deleted_by_non_owner(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $post = Post::factory()->create(['user_id' => $owner->id]);

        $result = $this->postService->deletePost($post->id, $otherUser->id);

        $this->assertFalse($result);
    }
}

