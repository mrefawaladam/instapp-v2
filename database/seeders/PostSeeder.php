<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\PostMedia;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();

        if ($users->isEmpty()) {
            $this->command->warn('No users found. Please run UserSeeder first.');
            return;
        }

        $postsPerUser = 5; 
        $totalPosts = $users->count() * $postsPerUser;

        $this->command->info("Creating {$totalPosts} posts...");

        foreach ($users as $user) {
            $userPostCount = rand(2, 8);  

            for ($i = 0; $i < $userPostCount; $i++) {
                $post = Post::factory()->create([
                    'user_id' => $user->id,
                    'created_at' => now()->subDays(rand(0, 60)), 
                ]);

                if (rand(1, 100) <= 70) {
                    $imageCount = rand(1, 3);
                    for ($j = 0; $j < $imageCount; $j++) {
                        $imageUrl = 'https://picsum.photos/800/800?random=' . rand(1, 1000);
                        
                        PostMedia::create([
                            'post_id' => $post->id,
                            'url' => $imageUrl,
                            'media_type' => 'image',
                            'media_order' => $j,
                        ]);
                    }
                }
            }
        }

        $this->command->info("Created " . Post::count() . " posts with media.");
    }
}

