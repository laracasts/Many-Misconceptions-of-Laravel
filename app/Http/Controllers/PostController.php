<?php

namespace App\Http\Controllers;

use App\Contracts\Logger;
use App\Models\Author;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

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
}
