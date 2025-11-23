<?php

namespace Database\Seeders;

use App\Models\Post;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PostsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $post = new Post();
        $post->name = 'Chainsawman, rezee arc';
        $post->content = 'The best 2025 anime movie';
        $post->category = 'Anime';
        $post->save();

        Post::factory(3)->create();
    }
}
