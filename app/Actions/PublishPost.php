<?php

namespace App\Actions;

use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class PublishPost
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function handle(User $user, array $data) : Post {
        if (! $user->is_author) {
            abort(403, 'Only authors can publish posts.');
        }

        $alreadyUsed = Post::query()
            ->where('author_id', $user->id)
            ->where('title', $data['title'])
            ->exists();

        if ($alreadyUsed) {
            throw new ValidationException::withMessages([
                'title' => 'You already used this title.',
            ]);
        }

        $post = Post::create([
            'title'     => $data['title'],
            'body'      => $data['body'],
            'author_id' => $user->id,
            'status'    => 'published',
        ]);

        Log::info("Post published: {$post->id} by {$user->id}");

        return $post;
    }
}
