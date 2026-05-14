@extends('layout')

@section('content')
<section class="p-6 overflow-auto flex-1">
    <div class="bg-white rounded-lg shadow-md p-8 max-w-2xl mx-auto">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">✏️ Chỉnh sửa Nhật ký kho</h2>

        <form method="POST" action="{{ route('inventory.update', $log->id) }}" class="space-y-5">
            @csrf
            @method('PUT')

            <!-- Vật liệu -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Vật liệu *</label>
                <select name="material_id"
                        class="w-full border rounded-md px-3 py-2 text-sm focus:ring focus:ring-indigo-200 focus:border-indigo-500"
                        required>
                    @foreach($materials as $mt)
                        <option value="{{ $mt->id }}" {{ $log->material_id == $mt->id ? 'selected' : '' }}>
                            {{ $mt->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Loại thao tác -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Loại thao tác *</label>
                <select name="action"
                        class="w-full border rounded-md px-3 py-2 text-sm focus:ring focus:ring-indigo-200 focus:border-indigo-500"
                        required>
                    <option value="import" {{ $log->action == 'import' ? 'selected' : '' }}>Nhập</option>
                    <option value="export" {{ $log->action == 'export' ? 'selected' : '' }}>Xuất</option>
                    <option value="adjust" {{ $log->action == 'adjust' ? 'selected' : '' }}>Điều chỉnh</option>
                </select>
            </div>

            <!-- Số lượng -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Số lượng *</label>
                <input type="number" name="quantity" value="{{ old('quantity', $log->quantity) }}"
                       class="w-full border rounded-md px-3 py-2 text-sm focus:ring focus:ring-indigo-200 focus:border-indigo-500"
                       min="0.001" step="0.001" required>
            </div>

            <!-- Đơn vị -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Đơn vị *</label>
                <input type="text" name="unit" value="{{ old('unit', $log->unit) }}"
                       class="w-full border rounded-md px-3 py-2 text-sm focus:ring focus:ring-indigo-200 focus:border-indigo-500"
                       required>
            </div>

            <!-- Ghi chú -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Ghi chú</label>
                <textarea name="note"
                          class="w-full border rounded-md px-3 py-2 text-sm focus:ring focus:ring-indigo-200 focus:border-indigo-500"
                          rows="3">{{ old('note', $log->note) }}</textarea>
            </div>

            <!-- Nút hành động -->
            <div class="flex justify-end gap-3 pt-4">
                <a href="{{ route('inventory.index') }}"
                   class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md text-sm hover:bg-gray-300 transition">
                    ❌ Hủy
                </a>
                <button type="submit"
                        class="px-4 py-2 bg-blue-600 text-white rounded-md text-sm hover:bg-blue-700 transition">
                    💾 Cập nhật
                </button>
            </div>
        </form>
    </div>
</section>
@endsection