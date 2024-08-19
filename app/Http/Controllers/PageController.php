<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PageController extends Controller
{
    // Menampilkan halaman berdasarkan slug
    public function show($slug)
    {
        $page = Post::select('*')
        ->where('post_type', 'page')
        ->where('slug', $slug)
        ->firstOrFail();

        $page->visit()->hourlyIntervals()->withIP()->withSession()->withUser();
        
        return view('view_page', compact('page'));
    }
}
