@extends('layout')

@section('content')
<section class="p-6 overflow-auto flex-1">
    <div class="bg-white rounded-lg shadow-md p-8 max-w-2xl mx-auto">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">➕ Thêm Đặt chỗ mới</h2>

        <form method="POST" action="{{ route('bookings.store') }}" class="space-y-5">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Workshop *</label>
                <select name="workshop_id"
                        class="w-full border rounded-md px-3 py-2 text-sm focus:ring focus:ring-indigo-200 focus:border-indigo-500"
                        required>
                    @foreach($workshops as $ws)
                        <option value="{{ $ws->id }}">{{ $ws->title }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tên khách hàng *</label>
                <input type="text" name="customer_name" value="{{ old('customer_name') }}"
                       class="w-full border rounded-md px-3 py-2 text-sm focus:ring focus:ring-indigo-200 focus:border-indigo-500"
                       required>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input type="email" name="customer_email" value="{{ old('customer_email') }}"
                       class="w-full border rounded-md px-3 py-2 text-sm focus:ring focus:ring-indigo-200 focus:border-indigo-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Số lượng *</label>
                <input type="number" name="quantity" value="{{ old('quantity', 1) }}"
                       class="w-full border rounded-md px-3 py-2 text-sm focus:ring focus:ring-indigo-200 focus:border-indigo-500"
                       min="1" required>
            </div>

            <div class="flex justify-end gap-3 pt-4">
                <a href="{{ route('bookings.index') }}"
                   class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md text-sm hover:bg-gray-300 transition">
                    ❌ Hủy
                </a>
                <button type="submit"
                        class="px-4 py-2 bg-green-600 text-white rounded-md text-sm hover:bg-green-700 transition">
                    ➕ Tạo mới
                </button>
            </div>
        </form>
    </div>
</section>
@endsection