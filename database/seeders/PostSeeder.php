<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::pluck('id');

        // kalau belum ada user
        if ($users->isEmpty()) {
            return;
        }

        $posts = [];

        // 8 post biasa
        for ($i = 1; $i <= 8; $i++) {
            $posts[] = [
                'user_id' => $users->random(),
                'content' => "Ini adalah dummy post ke-$i",
                'image' => null,
                'repost_from' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        Post::insert($posts);

        // ambil 2 post pertama buat repost
        $originalPosts = Post::take(2)->pluck('id');

        foreach ($originalPosts as $postId) {
            Post::create([
                'user_id' => $users->random(),
                'content' => 'Ini repost dari post ID ' . $postId,
                'image' => null,
                'repost_from' => $postId,
            ]);
        }
    }
}
