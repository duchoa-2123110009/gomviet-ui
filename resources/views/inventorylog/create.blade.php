@extends('layout')

@section('content')
<section class="p-6 overflow-auto flex-1">
    <div class="bg-white rounded-lg shadow-md p-8 max-w-2xl mx-auto">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">➕ Thêm Nhật ký kho</h2>

        <form method="POST" action="{{ route('inventory.store') }}" class="space-y-5">
            @csrf

            <!-- Vật liệu -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Vật liệu *</label>
                <select name="material_id"
                        class="w-full border rounded-md px-3 py-2 text-sm focus:ring focus:ring-indigo-200 focus:border-indigo-500"
                        required>
                    @foreach($materials as $mt)
                        <option value="{{ $mt->id }}">{{ $mt->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Loại thao tác -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Loại thao tác *</label>
                <select name="action"
                        class="w-full border rounded-md px-3 py-2 text-sm focus:ring focus:ring-indigo-200 focus:border-indigo-500"
                        required>
                    <option value="import">Nhập</option>
                    <option value="export">Xuất</option>
                    <option value="adjust">Điều chỉnh</option>
                </select>
            </div>

            <!-- Số lượng -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Số lượng *</label>
                <input type="number" name="quantity" value="{{ old('quantity', 0) }}"
                       class="w-full border rounded-md px-3 py-2 text-sm focus:ring focus:ring-indigo-200 focus:border-indigo-500"
                       min="0.001" step="0.001" required>
            </div>

            <!-- Đơn vị -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Đơn vị *</label>
                <input type="text" name="unit" value="{{ old('unit', 'pcs') }}"
                       class="w-full border rounded-md px-3 py-2 text-sm focus:ring focus:ring-indigo-200 focus:border-indigo-500"
                       required>
            </div>

            <!-- Ghi chú -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Ghi chú</label>
                <textarea name="note"
                          class="w-full border rounded-md px-3 py-2 text-sm focus:ring focus:ring-indigo-200 focus:border-indigo-500"
                          rows="3">{{ old('note') }}</textarea>
            </div>

            <!-- Nút hành động -->
            <div class="flex justify-end gap-3 pt-4">
                <a href="{{ route('inventory.index') }}"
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