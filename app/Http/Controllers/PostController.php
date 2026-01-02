<?php

namespace App\Http\Controllers;

use App\Models\Author;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PostController extends Controller
{
    public function index() {

        DB::enableQueryLog();
        
        $posts = Post::with([
            'author' => function($query) {
                $query->withCount('posts');
            },
        ])->get();

        dd(DB::getQueryLog());

        return view('posts.index', compact('posts'));
    }
}
