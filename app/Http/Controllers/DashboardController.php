<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Đếm số lượng booking theo trạng thái
        $data = [
            'pending'   => Booking::where('status', 'pending')->count(),
            'confirmed' => Booking::where('status', 'confirmed')->count(),
            'canceled'  => Booking::where('status', 'canceled')->count(),
            'completed' => Booking::where('status', 'completed')->count(),
        ];

        // Tổng doanh thu
        $totalRevenue = Booking::where('status', 'confirmed')
            ->orWhere('status', 'completed')
            ->sum('total_amount');

        return view('dashboard.index', compact('data', 'totalRevenue'));
    }
}