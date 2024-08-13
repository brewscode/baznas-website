<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        if (request()->ajax()) {
            $data = Category::select('id', 'title')
                ->where('is_active', true)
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
