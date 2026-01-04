<?php

namespace App\Http\Controllers;

use App\Contracts\Logger;
use App\Models\Author;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PostController extends Controller
{
    public function __construct(public Logger $logger) {}

    public function index() {

        // DB::enableQueryLog();
        
        $posts = Cache::remember('posts.active', 3600, function() {
            return Post::with([
                'author' => function($query) {
                    $query->withCount('posts');
                },
            ])->get();
        });

        // dd(DB::getQueryLog());

        return view('posts.index', compact('posts'));
    }

    public function store(Request $request)
    {
        // validation inline
        $data = $request->validate([
            'title' => ['required', 'string', 'min:5', 'max:120'],
            'body'  => ['required', 'string', 'min:20'],
        ]);

        $user = Auth::user();

        // business rule inline
        if (! $user->is_author) {
            abort(403, 'Only authors can publish posts.');
        }

        // more business rule inline
        $alreadyUsed = Post::query()
            ->where('author_id', $user->id)
            ->where('title', $data['title'])
            ->exists();

        if ($alreadyUsed) {
            return back()->withErrors([
                'title' => 'You already used this title.',
            ]);
        }

        // persistence inline
        $post = Post::create([
            'title'     => $data['title'],
            'body'      => $data['body'],
            'author_id' => $user->id,
            'status'    => 'published',
        ]);

        // side effects inline
        Log::info("Post published: {$post->id} by {$user->id}");

        // response formatting inline
        return redirect("/posts/{$post->id}")
            ->with('success', 'Published!');
    }
}
