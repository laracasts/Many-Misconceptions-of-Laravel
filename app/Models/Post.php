<?php

namespace App\Models;

use Database\Factories\PostFactory;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[UseFactory(PostFactory::class)]
class Post extends Model
{
    use HasFactory;
    
    protected $fillable = ['title', 'body', 'status', 'views', 'author_id'];
    
    public function author()
    {
        return $this->belongsTo(Author::class);
    }
    
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }
}
