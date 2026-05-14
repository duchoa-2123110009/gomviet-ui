<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;

class StaffController extends Controller
{
    // ✅ Check-in khách
    public function checkIn(Request $request)
    {
        $request->validate([
            'booking_id' => 'required|exists:bookings,id',
        ]);

        $booking = Booking::find($request->booking_id);
        $booking->status = 'checked_in';
        $booking->save();

        return response()->json([
            'message' => 'Khách đã check-in thành công',
            'booking' => $booking
        ]);
    }

    // ✅ Thanh toán tiền mặt
    public function paymentCash(Request $request)
    {
        $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'amount' => 'required|numeric|min:0',
        ]);

        $booking = Booking::find($request->booking_id);

        if ($request->amount < $booking->total_price) {
            return response()->json([
                'message' => 'Số tiền chưa đủ để thanh toán'
            ], 400);
        }

        $booking->status = 'paid';
        $booking->payment_method = 'cash';
        $booking->save();

        return response()->json([
            'message' => 'Thanh toán tiền mặt thành công',
            'booking' => $booking
        ]);
    }
}