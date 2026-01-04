<?php

namespace App\Http\Controllers;

use App\Actions\PublishPost;
use App\Contracts\Logger;
use App\Http\Requests\PublishPostRequest;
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

    public function store(PublishPostRequest $request, PublishPost $action)
    {
        $post = $action->handle(
            Auth::user(),
            $request->validated()
        );
        
        return redirect("/posts/{$post->id}")
            ->with('success', 'Published!');
    }
}
