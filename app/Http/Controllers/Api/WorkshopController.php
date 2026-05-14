<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Workshop;

class WorkshopController extends Controller
{
    // ✅ Danh sách workshop
    public function list(Request $request)
    {
        $limit = $request->limit ?? 20;

        $workshops = Workshop::orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();

        // ✅ Convert ảnh nếu có
        $workshops->transform(function ($item) {
            if (isset($item->image_url)) {
                $item->image_url = asset('storage/' . $item->image_url);
            }
            return $item;
        });

        return response()->json($workshops);
    }

    // ✅ Chi tiết workshop theo ID
    public function row($id)
    {
        $workshop = Workshop::findOrFail($id);

        $remaining_slots = max(
            $workshop->capacity - $workshop->bookings()
                ->whereIn('status',['pending','confirmed'])
                ->sum('seats'),
            0
        );

        return response()->json([
            'id' => $workshop->id,
            'title' => $workshop->title,       // 🔥 fix: trước là name
            'max_people' => $workshop->max_people,
            'current_people' => $workshop->current_people,
            'location' => $workshop->location,
            'start_time' => $workshop->start_time,
            'end_time' => $workshop->end_time,
            'remaining_slots' => $remaining_slots,
        ]);
    }

    // ✅ Chi tiết workshop dạng show
    public function show($id)
    {
        $workshop = Workshop::findOrFail($id);

        $remaining_slots = max(
            $workshop->capacity - $workshop->bookings()
                ->whereIn('status',['pending','confirmed'])
                ->sum('seats'),
            0
        );

        return response()->json([
            'id' => $workshop->id,
            'title' => $workshop->title,        // 🔥 fix: đồng bộ
            'description' => $workshop->description,
            'start_time' => $workshop->start_time,
            'end_time' => $workshop->end_time,
            'location' => $workshop->location,
            'max_people' => $workshop->max_people,
            'current_people' => $workshop->current_people,
            'remaining_slots' => $remaining_slots,
        ]);
    }
}
