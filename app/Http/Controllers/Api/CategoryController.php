<?php

namespace App\Http\Controllers\Api;

use App\Models\Category;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function list()
{
    $categories = Category::orderBy('created_at', 'desc')->get();

    $categories->transform(function ($item) {
        $item->image_url = asset('storage/' . $item->image_url);
        return $item;
    });

    return response()->json($categories);
}
}
