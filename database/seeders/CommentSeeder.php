<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;

class CommentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $posts = Post::all();
        $users = User::all();

        if ($posts->isEmpty() || $users->isEmpty()) {
            $this->command->warn('No posts or users found. Please run PostSeeder and UserSeeder first.');
            return;
        }

        $this->command->info("Creating comments for posts...");

        foreach ($posts as $post) {
            // Each post will have 0-10 comments (70% chance of having comments)
            if (rand(1, 100) <= 70) {
                $commentCount = rand(0, 10);
                $topLevelComments = [];

                for ($i = 0; $i < $commentCount; $i++) {
                    $comment = Comment::factory()->create([
                        'post_id' => $post->id,
                        'user_id' => $users->random()->id,
                        'parent_comment_id' => null,
                        'created_at' => now()->subDays(rand(0, 30)), // Random date within last 30 days
                    ]);

                    $topLevelComments[] = $comment;

                    // 30% chance of having replies to this comment
                    if (rand(1, 100) <= 30 && count($topLevelComments) > 0) {
                        $replyCount = rand(1, 3);
                        $parentComment = $topLevelComments[array_rand($topLevelComments)];

                        for ($j = 0; $j < $replyCount; $j++) {
                            Comment::factory()->create([
                                'post_id' => $post->id,
                                'user_id' => $users->random()->id,
                                'parent_comment_id' => $parentComment->id,
                                'created_at' => $parentComment->created_at->addMinutes(rand(1, 1440)), // Reply within 24 hours of parent
                            ]);
                        }
                    }
                }
            }
        }

        $this->command->info("Created " . Comment::count() . " comments.");
    }
}

