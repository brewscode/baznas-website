<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;

class PostController extends Controller
{
    // Menampilkan semua berita
    public function index()
    {
        $posts = Post::with([
            'author',
            'categories',
            'tags'
        ])
            ->select('*')
            ->where('post_type', 'post')
            ->get();

        return view('view_post_list', compact('posts'));
    }

    // Menampilkan berita berdasarkan slug
    public function show($slug = 'home')
    {
        $post = Post::select('*')
            ->where('post_type', 'post')
            ->where('slug', $slug)
            ->firstOrFail();

        $post->load(['author', 'categories', 'tags']);

        return view('view_post', compact('post'));
    }
}
