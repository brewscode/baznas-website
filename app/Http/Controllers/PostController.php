<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;

class PostController extends Controller
{
    // Show a post by slug
    public function show($slug = 'home')
    {
        $post = Post::select('*')
        ->where('post_type', 'post')
        ->where('slug', $slug)
        ->firstOrFail();

        $post->load(['author', 'categories', 'tags']);

        return View::make('view_post')->with('post', $post);
    }
}
