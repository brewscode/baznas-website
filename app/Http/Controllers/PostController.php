<?php

namespace App\Http\Controllers;

use App\Http\Requests\PostSearch\PostSearchRequest;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    // Menampilkan semua berita
    public function index(PostSearchRequest $request)
    {
        $posts = Post::with([
            'author',
            'categories',
            'tags'
        ])
            ->select('*')
            ->where('post_type', 'post')
            ->where('title', 'like', '%' . $request->keyword . '%')
            ->where('is_active', true)
            ->withTotalVisitCount()
            ->paginate(10)
            ->withQueryString();

        $categories = Category::select('id', 'title', 'meta_title', 'slug')
            ->where('is_active', true)
            ->get();

            //store visit()
        visitor()->visit(); 

        return view('view_post_list', compact('posts', 'categories'));
    }

    // Menampilkan semua berita berdasarkan category
    public function showByCategory(PostSearchRequest $request, $categorySlug)
    {
        $category = Category::where('slug', $categorySlug)->firstOrFail();

        $posts = Post::with([
            'author',
            'categories',
            'tags'
        ])
            ->select('*')
            ->where('post_type', 'post')
            ->whereHas('categories', function ($query) use ($category) {
                $query->where('category_id', $category->id);
            })
            ->where('title', 'like', '%' . $request->keyword . '%')
            ->where('is_active', true)
            ->withTotalVisitCount()
            ->paginate(10)
            ->withQueryString();

        $categories = Category::select('id', 'title', 'meta_title', 'slug')
            ->where('is_active', true)
            ->get();

            //store visit()
        visitor()->visit(); 
        
        return view('view_post_list', compact('posts', 'categories'));
    }

    // Menampilkan berita berdasarkan slug
    public function show($slug)
    {
        $post = Post::select('*')
            ->where('post_type', 'post')
            ->where('slug', $slug)
            ->withTotalVisitCount()
            ->firstOrFail();

        $post->load(['author', 'categories', 'tags']);
        // untuk visitor counter
        $post->visit()->hourlyIntervals()->withIP()->withSession()->withUser();

        // $category = $post->categories->pluck('id')->toArray();
        // $relatedPost = Post::select('id', 'title', 'thumbnail', 'slug', 'created_at')
        // ->where('post_type', 'post')
        // ->whereHas('categories', function($query) use ($category) {
        //     $query->whereIn('categories.id', $category);
        // })
        // ->limit(6)
        // ->get();

        $categories = Category::select('id', 'title', 'meta_title', 'slug')
            ->where('is_active', true)
            ->get();

        return view('view_post', compact('post', 'categories'));
    }
}
