@extends('layout')

@section('content')
<section class="p-6 overflow-auto flex-1">
    <div class="bg-white rounded-lg shadow-md p-8 max-w-2xl mx-auto">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">➕ Thêm Workshop mới</h2>

        <form method="POST" action="{{ route('workshops.store') }}" class="space-y-5">
            @csrf

            <!-- Tiêu đề -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tiêu đề <span class="text-red-500">*</span></label>
                <input type="text" name="title" value="{{ old('title') }}"
                       class="w-full border rounded-md px-3 py-2 text-sm focus:ring focus:ring-indigo-200 focus:border-indigo-500"
                       required>
                @error('title')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Mô tả -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Mô tả</label>
                <textarea name="description"
                          class="w-full border rounded-md px-3 py-2 text-sm focus:ring focus:ring-indigo-200 focus:border-indigo-500"
                          rows="3">{{ old('description') }}</textarea>
            </div>

            <!-- Thời gian bắt đầu -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Thời gian bắt đầu <span class="text-red-500">*</span></label>
                <input type="datetime-local" name="start_time" value="{{ old('start_time') }}"
                       class="w-full border rounded-md px-3 py-2 text-sm focus:ring focus:ring-indigo-200 focus:border-indigo-500"
                       required>
            </div>

            <!-- Thời gian kết thúc -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Thời gian kết thúc <span class="text-red-500">*</span></label>
                <input type="datetime-local" name="end_time" value="{{ old('end_time') }}"
                       class="w-full border rounded-md px-3 py-2 text-sm focus:ring focus:ring-indigo-200 focus:border-indigo-500"
                       required>
            </div>

            <!-- Địa điểm -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Địa điểm</label>
                <input type="text" name="location" value="{{ old('location') }}"
                       class="w-full border rounded-md px-3 py-2 text-sm focus:ring focus:ring-indigo-200 focus:border-indigo-500"
                       placeholder="Ví dụ: Xưởng gốm Quận 2">
            </div>

            <!-- Sức chứa -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Sức chứa</label>
                <input type="number" name="capacity" value="{{ old('capacity', 10) }}"
                       class="w-full border rounded-md px-3 py-2 text-sm focus:ring focus:ring-indigo-200 focus:border-indigo-500"
                       min="1">
            </div>

            <!-- Giá vé -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Giá vé</label>
                <input type="number" name="price" value="{{ old('price', 0) }}"
                       class="w-full border rounded-md px-3 py-2 text-sm focus:ring focus:ring-indigo-200 focus:border-indigo-500"
                       min="0">
            </div>


<!-- Số lượng hiện tại -->
<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">Số lượng hiện tại</label>
    <input type="number" name="current_people" value="{{ old('current_people', 0) }}"
           class="w-full border rounded-md px-3 py-2 text-sm focus:ring focus:ring-indigo-200 focus:border-indigo-500"
           min="0">
</div>

            <!-- Nút hành động -->
            <div class="flex justify-end gap-3 pt-4">
                <a href="{{ route('workshops.index') }}"
                   class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md text-sm hover:bg-gray-300 transition">
                    ❌ Hủy
                </a>
                <button type="submit"
                        class="px-4 py-2 bg-indigo-600 text-white rounded-md text-sm hover:bg-indigo-700 transition">
                    ➕ Tạo mới
                </button>
            </div>
        </form>
    </div>
</section>
@endsection