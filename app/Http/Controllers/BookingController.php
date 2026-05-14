<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Workshop;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with('workshop')->paginate(10);
        return view('booking.index', compact('bookings'));
    }

    public function create()
    {
        $workshops = Workshop::all();
        return view('booking.create', compact('workshops'));
    }

public function store(Request $request)
{
    $request->validate([
        'workshop_id'    => 'required|exists:workshops,id',
        'name'           => 'required|string|max:255',
        'phone'          => 'required|string|max:20',
        'email'          => 'nullable|email',
        'note'           => 'nullable|string',
        'qty'            => 'required|integer|min:1', // ✅ validate đúng field từ frontend
    ]);

    $workshop = Workshop::findOrFail($request->workshop_id);

    // Kiểm tra capacity
    if ($workshop->current_people + $request->qty > $workshop->capacity) {
        return redirect()->back()->withErrors(['message' => 'Workshop đã đủ số lượng, không thể đăng ký thêm']);
    }

    // ✅ Tính tổng tiền dựa trên cột price của workshop
    $total = $workshop->price * $request->qty;

    // Tạo booking
  $booking = Booking::create([
    'user_id'        => $user->id,                       // nếu có user
    'workshop_id'    => $workshop->id,
    'customer_name'  => $request->name,
    'customer_phone' => $request->phone,
    'customer_email' => $request->email ?? null,
    'seats'          => $request->quantity,
    'note'           => $request->note ?? null,
    'total_amount'   => $workshop->price * $request->quantity,
    'status'         => 'pending',
    'payment_status' => 'pending',
]);





    // Cập nhật số người hiện tại
    $workshop->increment('current_people', $request->qty);

    return redirect()->route('bookings.index')->with('success', 'Đặt chỗ thành công');
}

    public function edit($id)
{
    $booking   = Booking::findOrFail($id);
    $workshops = Workshop::all();
    return view('booking.edit', compact('booking', 'workshops'));
}
public function updateStatus(Request $request, $id)
{
    $request->validate([
        'status' => 'required|in:pending,confirmed,canceled,completed',
    ]);

    $booking = Booking::findOrFail($id);
    $booking->status = $request->status;
    $booking->save();

    return response()->json([
        'message' => 'Cập nhật trạng thái thành công',
        'booking' => $booking
    ]);
}
public function bookAndPay(Request $request)
{
    \Log::info('BOOKING_VNPAY_REQUEST', $request->all());

    $request->validate([
        'workshop_id' => 'required|exists:workshops,id',
        'name'        => 'required|string',
        'phone'       => 'required|string',
        'email'       => 'nullable|email',
        'quantity'    => 'required|integer|min:1',
        'note'        => 'nullable|string',
    ]);

    $workshop = Workshop::lockForUpdate()->findOrFail($request->workshop_id);

    $remaining = $workshop->capacity - $workshop->current_people;

    \Log::info('BOOKING CHECK', [
        'workshop_id' => $workshop->id,
        'capacity' => $workshop->capacity,
        'current_people' => $workshop->current_people,
        'remaining' => $remaining,
        'quantity' => $request->quantity,
    ]);

    if ($request->quantity > $remaining) {
        return response()->json([
            'message' => 'Không đủ chỗ trống'
        ], 400);
    }

    $total = $workshop->price * $request->quantity;

    // ✅ TẠO BOOKING (KHÔNG TRỪ SLOT)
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

    // ✅ TẠO LINK VNPAY
    $vnpData = [
        "vnp_Version" => "2.1.0",
        "vnp_TmnCode" => config('vnpay.tmn_code'),
        "vnp_Amount" => $total * 100,
        "vnp_Command" => "pay",
        "vnp_CreateDate" => date('YmdHis'),
        "vnp_CurrCode" => "VND",
        "vnp_IpAddr" => $request->ip(),
        "vnp_Locale" => "vn",
        "vnp_OrderInfo" => "Thanh toán workshop #" . $booking->id,
        "vnp_OrderType" => "billpayment",
        "vnp_ReturnUrl" => config('vnpay.return_url'),
        "vnp_TxnRef" => $booking->id,
    ];

    ksort($vnpData);
    $hashData = urldecode(http_build_query($vnpData));
    $secureHash = hash_hmac('sha512', $hashData, config('vnpay.hash_secret'));

    $paymentUrl = config('vnpay.url') . '?' . http_build_query($vnpData)
        . '&vnp_SecureHash=' . $secureHash;

    \Log::info('VNPAY PAYMENT URL', [
        'booking_id' => $booking->id,
        'payment_url' => $paymentUrl
    ]);

    return response()->json([
        'booking_id' => $booking->id,
        'payment_url' => $paymentUrl
    ]);
}



public function update(Request $request, $id)
{
    $request->validate([
        'workshop_id'    => 'required|exists:workshops,id',
        'customer_name'  => 'required|string|max:255',
        'customer_phone' => 'nullable|string|max:20',
        'customer_email' => 'nullable|email',
        'seats'          => 'required|integer|min:1',
        'status'         => 'required|in:pending,confirmed,canceled,completed',
        'note'           => 'nullable|string',
    ]);

    $booking  = Booking::findOrFail($id);
    $workshop = Workshop::findOrFail($request->workshop_id);

    $total = $workshop->price * $request->seats;

    $booking->update([
        'workshop_id'    => $request->workshop_id,
        'customer_name'  => $request->customer_name,
        'customer_phone' => $request->customer_phone,
        'customer_email' => $request->customer_email,
        'seats'          => $request->seats,
        'status'         => $request->status,
        'total_amount'   => $total,
        'note'           => $request->note,
    ]);
     // ✅ Nếu trạng thái là confirmed thì chuyển sang trang thanh toán
    if ($booking->status === 'confirmed') {
        return redirect()->route('payment.show', $booking->id);
    }


    return redirect()->route('bookings.index')->with('success', 'Cập nhật thành công');
}

    public function destroy($id)
    {
        Booking::destroy($id);
        return redirect()->route('bookings.index')->with('success', 'Xóa thành công');
    }

    // ✅ Admin thêm booking (không kiểm tra capacity)
    public function storeAdmin(Request $request)
    {
        $request->validate([
            'workshop_id'    => 'required|exists:workshops,id',
            'customer_name'  => 'required|string|max:255',
            'customer_email' => 'nullable|email',
            'quantity'       => 'required|integer|min:1',
        ]);

        $workshop = Workshop::findOrFail($request->workshop_id);
        $total    = $workshop->price * $request->quantity;

        Booking::create([
            'workshop_id'    => $workshop->id,
            'customer_name'  => $request->customer_name,
            'customer_email' => $request->customer_email,
            'quantity'       => $request->quantity,
            'total_price'    => $total,
            'booking_date'   => now(),
        ]);

        return redirect()->route('bookings.index')->with('success', 'Đặt chỗ thành công');
    }
}