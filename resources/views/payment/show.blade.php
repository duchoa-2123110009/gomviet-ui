@extends('layout')

@section('content')
<div class="p-6 max-w-lg mx-auto bg-white rounded-lg shadow-md">
    <h2 class="text-2xl font-bold mb-6">💳 Thanh toán Workshop</h2>

    <p><strong>Khách hàng:</strong> {{ $booking->customer_name }}</p>
    <p><strong>Email:</strong> {{ $booking->customer_email }}</p>
    <p><strong>Số lượng ghế:</strong> {{ $booking->seats }}</p>
    <p><strong>Tổng tiền:</strong> {{ number_format($booking->total_amount, 0, ',', '.') }} VND</p>

    <form method="POST" action="{{ route('payment.process', $booking->id) }}" class="mt-6">
        @csrf
        <button type="submit"
                class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 transition">
            Thanh toán ngay
        </button>
    </form>
</div>
@endsection