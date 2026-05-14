<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Workshop;
use Illuminate\Support\Facades\DB;

class VnpayController extends Controller
{
    // Tạo link thanh toán
   public function createPayment(Request $request)
{
    date_default_timezone_set('Asia/Ho_Chi_Minh');

    $vnp_TmnCode = env('VNPAY_TMN_CODE');
    $vnp_HashSecret = env('VNPAY_HASH_SECRET');
    $vnp_Url = env('VNPAY_URL');
    $vnp_Returnurl = env('VNPAY_RETURN_URL');

    $vnp_TxnRef = time();
    $vnp_OrderInfo = "Thanh toan booking";
    $vnp_OrderType = "other";
    $vnp_Amount = 100000 * 100; // test
    $vnp_Locale = "vn";
    $vnp_IpAddr = request()->ip();

    $vnp_Params = [
        "vnp_Version" => "2.1.0",
        "vnp_TmnCode" => $vnp_TmnCode,
        "vnp_Amount" => $vnp_Amount,
        "vnp_Command" => "pay",
        "vnp_CreateDate" => date('YmdHis'),
        "vnp_CurrCode" => "VND",
        "vnp_IpAddr" => $vnp_IpAddr,
        "vnp_Locale" => $vnp_Locale,
        "vnp_OrderInfo" => $vnp_OrderInfo,
        "vnp_OrderType" => $vnp_OrderType,
        "vnp_ReturnUrl" => $vnp_Returnurl,
        "vnp_TxnRef" => $vnp_TxnRef,
    ];

   ksort($vnp_Params);

$hashData = [];
foreach ($vnp_Params as $key => $value) {
    if ($value !== null && $value !== '') {
        $hashData[] = $key . '=' . $value;
    }
}
$hashData = implode('&', $hashData);

$vnp_SecureHash = hash_hmac(
    'sha512',
    $hashData,
    env('VNPAY_HASH_SECRET')
);

$vnp_Params['vnp_SecureHash'] = $vnp_SecureHash;

$paymentUrl = env('VNPAY_URL') . '?' . http_build_query($vnp_Params);

}


    // Xử lý return từ VNPay
    public function returnPayment(Request $request)
{
    $vnp_HashSecret = env('VNPAY_HASH_SECRET');

    $query = $request->all();
    $secureHash = $query['vnp_SecureHash'] ?? null;

    unset($query['vnp_SecureHash'], $query['vnp_SecureHashType']);

    ksort($query);

    $hashData = '';
    foreach ($query as $key => $value) {
        if ($value !== '') {
            $hashData .= $key . '=' . $value . '&';
        }
    }
    $hashData = rtrim($hashData, '&');

    $checkHash = hash_hmac('sha512', $hashData, $vnp_HashSecret);

    if (!hash_equals($secureHash, $checkHash)) {
        return redirect(env('FRONTEND_URL') .
            "/payment-result?status=error&message=Invalid signature");
    }

    $status = $request->vnp_ResponseCode === '00' ? 'success' : 'error';
    $txnRef = $request->vnp_TxnRef;

    return redirect(env('FRONTEND_URL') .
        "/payment-result?status=$status&txnRef=$txnRef");
}

}
