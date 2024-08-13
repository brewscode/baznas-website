<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Tag;
use Illuminate\Http\Request;

class TagController extends Controller
{
    public function index()
    {
        if (request()->ajax()) {
            $data = Tag::select('id', 'title')
                ->where(function ($q) {
                    if (!empty(request()->get('query'))) {
                        return $q->where('name', 'like', '%' . request()->get('query') . '%');
                    }
                })
                ->orderBy('id', 'asc')
                ->simplePaginate(5);

            return response()->json($data);
        }
    }
}
