<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PostComment;
use App\Models\User;

class PostCommentSeeder extends Seeder
{
    public function run(): void
    {
        $userIds = User::pluck('id')->toArray();
        $postIds = [5, 6];

        $comments = [
            'Nice post!',
            'Thanks for sharing 👍',
            'Very helpful',
            'Interesting point of view',
            'I totally agree with this',
            'Good explanation',
            'This is awesome 🔥',
            'Well written!',
            'Keep it up',
            'Looking forward to more posts',
        ];

        for ($i = 0; $i < 10; $i++) {
            PostComment::create([
                'user_id' => fake()->randomElement($userIds),
                'post_id' => fake()->randomElement($postIds),
                'comment' => fake()->randomElement($comments),
            ]);
        }
    }
}
