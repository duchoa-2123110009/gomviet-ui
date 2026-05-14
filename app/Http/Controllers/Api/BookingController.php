<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Workshop;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class BookingController extends Controller
{
    // =========================
    // 🔍 TÌM BOOKING THEO PHONE
    // =========================
    public function findByPhone($phone)
    {
        $booking = Booking::where('customer_phone', $phone)->first();

        if (!$booking) {
            return response()->json(['message' => 'Không tìm thấy booking'], 404);
        }

        return response()->json([
            'message' => 'Thông tin booking',
            'booking' => $booking
        ]);
    }
public function confirm(Request $request)
{
    try {
        $bookingId = $request->input('booking_id');

        if (!$bookingId) {
            return response()->json(['message' => 'booking_id không hợp lệ'], 400);
        }

        $booking = Booking::find($bookingId);

        if (!$booking) {
            return response()->json(['message' => 'Booking không tồn tại'], 404);
        }

        // CẬP NHẬT trạng thái & payment_status
        $booking->status = 'confirmed';        // pending -> confirmed
        $booking->payment_status = 'paid';     // unpaid -> paid
        $booking->save();

        return response()->json([
            'message' => 'Xác nhận thanh toán thành công',
            'booking' => $booking
        ]);

    } catch (\Exception $e) {
        \Log::error('CONFIRM ERROR: '.$e->getMessage(), ['trace' => $e->getTraceAsString()]);
        return response()->json([
            'message' => 'Lỗi xác nhận thanh toán',
            'error' => $e->getMessage()
        ], 500);
    }
}





    // ==================================
    // 🚀 BOOK + TẠO LINK VNPAY (CHÍNH)
    // ==================================
    public function bookAndPay(Request $request)
    {
        $request->validate([
            'workshop_id' => 'required|exists:workshops,id',
            'name'        => 'required|string',
            'phone'       => 'required|string',
            'email'       => 'nullable|email',
            'quantity'    => 'required|integer|min:1',
            'note'        => 'nullable|string',
        ]);

        return DB::transaction(function () use ($request) {

            // 1️⃣ LOCK WORKSHOP
            $workshop = Workshop::lockForUpdate()->findOrFail($request->workshop_id);

            $remaining = $workshop->capacity - $workshop->current_people;
            if ($request->quantity > $remaining) {
                return response()->json([
                    'message' => "Chỉ còn {$remaining} chỗ trống"
                ], 400);
            }
            

            $total = $workshop->price * $request->quantity;

            // 2️⃣ TẠO BOOKING PENDING
            $booking = Booking::create([
                'workshop_id'    => $workshop->id,
                'customer_name'  => $request->name,
                'customer_phone' => $request->phone,
                'customer_email' => $request->email,
                'seats'          => $request->quantity,
                'note'           => $request->note,
                'total_amount'   => $total,
                'status'         => 'pending',
                'payment_status' => 'pending',
            ]);

            // 3️⃣ THÔNG TIN VNPAY
            $vnp_TmnCode    = config('vnpay.tmn_code');
            $vnp_HashSecret = config('vnpay.hash_secret');
            $vnp_Url        = config('vnpay.url');
            $vnp_ReturnUrl  = config('vnpay.return_url');

            $vnpData = [
                "vnp_Version"    => "2.1.0",
                "vnp_TmnCode"    => $vnp_TmnCode,
                "vnp_Amount"     => $total * 100,
                "vnp_Command"    => "pay",
                "vnp_CreateDate" => Carbon::now('Asia/Ho_Chi_Minh')->format('YmdHis'),
                "vnp_CurrCode"   => "VND",
                "vnp_IpAddr"     => $request->ip(),
                "vnp_Locale"     => "vn",
                "vnp_OrderInfo"  => "Thanh toán workshop #" . $booking->id,
                "vnp_OrderType"  => "billpayment",
                "vnp_ReturnUrl"  => $vnp_ReturnUrl,
                "vnp_TxnRef"     => $booking->id,
            ];

            // 4️⃣ SORT + HASH (CHUẨN VNPAY)
            ksort($vnpData);

            $hashdata = "";
            $query = "";
            $i = 0;

            foreach ($vnpData as $key => $value) {
                if ($i == 1) {
                    $hashdata .= '&' . urlencode($key) . "=" . urlencode($value);
                } else {
                    $hashdata .= urlencode($key) . "=" . urlencode($value);
                    $i = 1;
                }
                $query .= urlencode($key) . "=" . urlencode($value) . '&';
            }

            $query = rtrim($query, '&');

            $secureHash = hash_hmac('sha512', $hashdata, $vnp_HashSecret);

            $paymentUrl = $vnp_Url . "?" . $query . "&vnp_SecureHash=" . $secureHash;

            return response()->json([
                'booking_id'  => $booking->id,
                'payment_url' => $paymentUrl
            ]);
        });
    }

    // =========================
    // 🔄 VNPAY RETURN
    // =========================
    public function vnpayReturn(Request $request)
    {
        $bookingId    = $request->get('vnp_TxnRef');
        $responseCode = $request->get('vnp_ResponseCode');

        $booking = Booking::find($bookingId);

        if ($booking && $responseCode === '00') {
            DB::transaction(function () use ($booking) {
                $workshop = Workshop::lockForUpdate()->find($booking->workshop_id);
                $workshop->increment('current_people', $booking->seats);

                $booking->update([
                    'status'         => 'confirmed',
                    'payment_status' => 'paid',
                ]);
            });
        }

        return redirect(
            config('app.frontend_url') .
            '/payment-result?status=' .
            ($responseCode === '00' ? 'success' : 'fail')
        );
    }

    // =========================
    // 📄 ADMIN / KHÁC (GIỮ NGUYÊN)
    // =========================
    public function index(Request $request)
    {
        return Booking::with('workshop')
            ->orderBy('created_at', 'desc')
            ->paginate($request->input('limit', 20));
    }

    public function show($id)
    {
        $booking = Booking::with('workshop')->find($id);
        if (!$booking) return response()->json(['error' => 'Not found'], 404);
        return response()->json($booking);
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,canceled,completed',
        ]);

        $booking = Booking::findOrFail($id);
        $booking->update(['status' => $request->status]);

        return response()->json([
            'message' => 'Cập nhật trạng thái thành công',
            'booking' => $booking
        ]);
    }

    public function destroy($id)
    {
        $booking = Booking::find($id);
        if (!$booking) return response()->json(['error' => 'Not found'], 404);
        $booking->delete();
        return response()->json(['message' => 'Deleted']);
    }
}
