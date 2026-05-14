<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::query()->orderBy('created_at', 'desc')->paginate(20);
        return view('order.index', compact('orders'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'image_url' => 'required|image|max:5120', // max 5MB
        ]);
        $order = new Order();
        $order->name = $request->name;
        //upload file
        $file = $request->file('image_url');
        $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
        // lưu vào disk public (storage/app/public)
        $path = $file->storeAs('images/orders', $filename, 'public'); // returns images/xxxxx.jpg
        $order->image_url = $path;
        //end upload file
        if ($order->save()) {
            return redirect()->route('order.index')->with('success', 'Thêm thành công');;
        }
    }
    public function edit($id)
    {
        $order = Order::find($id);
        return view('order.edit', compact('order'));
    }
    public function show($id)
    {
        $order = Order::find($id);
        return view('order.show', compact('order'));
    }
    public function update(Request $request, $id)
    {
        // $request->validate([
        //     'image_url' => '|image|max:5120', // max 5MB
        // ]);
        $order = Order::find($id);
        $order->name = $request->name;
        //upload file
        if ($request->has('image_url')) {
            $file = $request->file('image_url');
            $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('images/orders', $filename, 'public'); // returns images/xxxxx.jpg
            $order->image_url = $path;
        }
        //end upload file
        if ($order->save()) {
            return redirect()->route('order.index');
        }
    }
    public function destroy($id)
    {
        $order = Order::find($id);
        if ($order->delete()) {
            return redirect()->route('order.index');
        }
    }
}
