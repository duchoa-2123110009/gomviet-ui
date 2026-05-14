<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    // ✅ Danh sách sản phẩm
 public function list(Request $request)
{
    $limit = $request->limit ?? 20;

    $query = Product::orderBy('created_at', 'desc');

    // ✅ Filter theo category_id (nếu có)
    if ($request->has('category_id')) {
        $query->where('category_id', $request->category_id);
    }

    $products = $query->limit($limit)->get();

    // ✅ Convert ảnh thành URL đầy đủ
    $products->transform(function ($item) {
        $item->image_url = asset('storage/' . $item->image_url);
        return $item;
    });

    return response()->json($products);
}


    // ✅ Chi tiết 1 sản phẩm
    public function row($id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json(['error' => 'Không tìm thấy sản phẩm'], 404);
        }

        $product->image_url = asset('storage/' . $product->image_url);

        return response()->json($product);
    }

    // ✅ Sản phẩm nổi bật
    public function featured()
    {
        $products = Product::where('is_featured', 1)
            ->orderBy('created_at', 'desc')
            ->get();

        $products->transform(function ($item) {
            $item->image_url = asset('storage/' . $item->image_url);
            return $item;
        });

        return response()->json($products);
    }

    // ✅ Sản phẩm phổ biến
    public function popular()
    {
        $products = Product::orderBy('views', 'desc')
            ->limit(10)
            ->get();

        $products->transform(function ($item) {
            $item->image_url = asset('storage/' . $item->image_url);
            return $item;
        });

        return response()->json($products);
    }

    // ✅ Sản phẩm liên quan
    public function related($id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json(['error' => 'Không tìm thấy sản phẩm'], 404);
        }

        $related = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $id)
            ->limit(6)
            ->get();

        $related->transform(function ($item) {
            $item->image_url = asset('storage/' . $item->image_url);
            return $item;
        });

        return response()->json($related);
    }
}