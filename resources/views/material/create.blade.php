@extends('layout')

@section('content')
<section class="p-6 overflow-auto flex-1">
    <div class="bg-white rounded-lg shadow-md p-8 max-w-2xl mx-auto">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">➕ Thêm Vật liệu mới</h2>

        <form method="POST" action="{{ route('materials.store') }}" class="space-y-5">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tên vật liệu *</label>
                <input type="text" name="name" value="{{ old('name') }}"
                       class="w-full border rounded-md px-3 py-2 text-sm focus:ring focus:ring-indigo-200 focus:border-indigo-500"
                       required>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Mô tả</label>
                <textarea name="description"
                          class="w-full border rounded-md px-3 py-2 text-sm focus:ring focus:ring-indigo-200 focus:border-indigo-500"
                          rows="3">{{ old('description') }}</textarea>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Số lượng *</label>
                    <input type="number" name="quantity" value="{{ old('quantity', 0) }}"
                           class="w-full border rounded-md px-3 py-2 text-sm focus:ring focus:ring-indigo-200 focus:border-indigo-500"
                           min="0" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Đơn vị *</label>
                    <input type="text" name="unit" value="{{ old('unit') }}"
                           class="w-full border rounded-md px-3 py-2 text-sm focus:ring focus:ring-indigo-200 focus:border-indigo-500"
                           required>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Ngày nhập</label>
                <input type="date" name="import_date" value="{{ old('import_date') }}"
                       class="w-full border rounded-md px-3 py-2 text-sm focus:ring focus:ring-indigo-200 focus:border-indigo-500">
            </div>

            <div class="flex justify-end gap-3 pt-4">
                <a href="{{ route('materials.index') }}"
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