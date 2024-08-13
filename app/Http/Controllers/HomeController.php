<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Stevebauman\Purify\Facades\Purify;

class HomeController extends Controller
{
    public function index()
    {
        $topNews = Post::select('author_id',
        'post_type',
        'title',
        'meta_title',
        'slug',
        'thumbnail',
        'summary',
        'body',
        'is_active')
        ->where('post_type', 'post')
        ->limit(10)
        ->get();

        // dd(strip_tags($topNews[1]->body));
        // dd($cleaned = Purify::clean(html_entity_decode($topNews[1]->body)));

        return view('home', compact('topNews'));
    }
}
