<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;

class PageController extends Controller
{
    // Show a page by slug
    public function show($slug = 'home')
    {
        $page = Post::select('*')
        ->where('post_type', 'page')
        ->where('slug', $slug)
        ->firstOrFail();

        return View::make('view_page')->with('page', $page);
    }
}
