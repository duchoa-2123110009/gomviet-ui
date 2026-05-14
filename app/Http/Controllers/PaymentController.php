<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;

class PaymentController extends Controller
{
    public function show($id)
    {
        $booking = Booking::findOrFail($id);

        if ($booking->status !== 'confirmed') {
            return redirect()->route('home')
                ->withErrors(['message' => 'Booking chưa được xác nhận, không thể thanh toán']);
        }

        return view('payment.show', compact('booking'));
    }

    public function process(Request $request, $id)
    {
        $booking = Booking::findOrFail($id);

        if ($booking->status !== 'confirmed') {
            return redirect()->route('home')
                ->withErrors(['message' => 'Booking chưa được xác nhận, không thể thanh toán']);
        }

        $booking->update([
            'payment_status' => 'paid',
            'status'         => 'completed',
        ]);

        return redirect()->route('home')->with('success', 'Thanh toán thành công!');
    }
}