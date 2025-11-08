<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FollowSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();
        $totalUsers = $users->count();

        if ($totalUsers < 2) {
            $this->command->warn('Need at least 2 users to create follows. Please run UserSeeder first.');
            return;
        }

        $followsToCreate = min(500, $totalUsers * 10);  
        $created = 0;

        $this->command->info("Creating {$followsToCreate} follow relationships...");

        for ($i = 0; $i < $followsToCreate; $i++) {
            $follower = $users->random();
            $following = $users->random();

            if ($follower->id === $following->id) {
                continue;
            }

            $exists = DB::table('follows')
                ->where('follower_id', $follower->id)
                ->where('following_id', $following->id)
                ->exists();

            if (!$exists) {
                DB::table('follows')->insert([
                    'follower_id' => $follower->id,
                    'following_id' => $following->id,
                    'status' => 'active',
                    'created_at' => now()->subDays(rand(0, 30)),
                ]);
                $created++;
            }
        }

        $this->command->info("Created {$created} follow relationships.");
    }
}

