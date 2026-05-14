<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Banner;

class BannerController extends Controller
{
    public function list(Request $request)
    {
        $limit = $request->limit ?? 10;

        $banners = Banner::orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();

        // ✅ Convert đường dẫn ảnh thành URL đầy đủ
        $banners->transform(function ($item) {
            $item->image_url = asset('storage/' . $item->image_url);
            return $item;
        });

        return response()->json($banners);
    }
}