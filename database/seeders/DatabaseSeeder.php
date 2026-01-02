<?php

namespace Database\Seeders;

use App\Models\Author;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Create 10 authors
        $authors = Author::factory(10)->create();
        
        // Each author gets 10 posts
        $authors->each(function ($author) {
            $posts = Post::factory(10)->create([
                'author_id' => $author->id,
            ]);
            
            // Each post gets 0-5 comments
            $posts->each(function ($post) {
                Comment::factory(rand(0, 5))->create([
                    'post_id' => $post->id,
                ]);
            });
        });
        
        echo "Created 10 authors, 100 posts, and random comments\n";
    }
}
