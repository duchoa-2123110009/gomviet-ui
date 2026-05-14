@extends('layout')

@section('content')
<div class="max-w-lg mx-auto bg-white shadow-md rounded-lg p-6 mt-6">
    <h2 class="text-2xl font-bold mb-4 text-indigo-700">✏️ Chỉnh sửa người dùng</h2>

    <!-- Hiển thị lỗi -->
    @if ($errors->any())
        <div class="bg-red-100 text-red-700 text-sm p-3 rounded mb-4">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Form update -->
    <form action="{{ route('users.update', $user->id) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Tên</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}"
                   class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}"
                   class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Số điện thoại</label>
            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                   class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Vai trò</label>
            <select name="roles"
                    class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                <option value="admin" {{ $user->roles === 'admin' ? 'selected' : '' }}>Admin</option>
                <option value="customer" {{ $user->roles === 'customer' ? 'selected' : '' }}>Customer</option>
                <option value="staff" {{ $user->roles === 'staff' ? 'selected' : '' }}>staff</option>
            </select>
        </div>

        <button type="submit"
                class="w-full bg-indigo-600 text-white py-2 rounded-md hover:bg-indigo-700 transition font-semibold flex items-center justify-center gap-2">
            <i class="fas fa-save"></i>
            <span>Cập nhật</span>
        </button>
    </form>
</div>
@endsection