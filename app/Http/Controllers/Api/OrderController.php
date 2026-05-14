<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Exception;

class OrderController extends Controller
{
    public function create(Request $request)
    {
        try {
            $validated = $request->validate([
                'user_id' => 'required|integer',
                'address' => 'required|string',
                'phone' => 'required|string',
                'payment_method' => 'required|string',
                'total_amount' => 'required|numeric',
                'items' => 'required|array|min:1',
            ]);

            $order = Order::create([
                'user_id' => $validated['user_id'],
                'name' => $request->name ?? '',
                'email' => $request->email ?? '',
                'phone' => $validated['phone'],
                'address' => $validated['address'],
                'payment_method' => $validated['payment_method'],
                'shipping_method' => 'Standard',
                'note' => $request->note ?? '',
                'total_amount' => $validated['total_amount'],
            ]);

            foreach ($validated['items'] as $item) {
                OrderDetail::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Đặt hàng thành công!',
                'order_id' => $order->id
            ], 201);
        } catch (Exception $e) {
            \Log::error('❌ Lỗi tạo đơn hàng: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Lỗi tạo đơn hàng: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function getOrdersByUser($user_id)
    {
        try {
            $orders = Order::where('user_id', $user_id)
                ->with(['details.product'])
                ->orderBy('created_at', 'desc')
                ->get();

            return response()->json(['orders' => $orders]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Lỗi lấy đơn hàng: ' . $e->getMessage()
            ], 500);
        }
    }
}