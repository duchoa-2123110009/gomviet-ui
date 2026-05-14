@extends('layout')

@section('content')
<div class="max-w-2xl mx-auto bg-white shadow-md rounded-lg p-6 mt-6">
    <h2 class="text-2xl font-bold mb-4 text-indigo-700">➕ Thêm người dùng</h2>

    <form action="{{ route('users.store') }}" method="POST">
        @csrf

        <label class="block mb-2">Tên</label>
        <input type="text" name="name" class="w-full border rounded p-2 mb-4" required>

        <label class="block mb-2">Email</label>
        <input type="email" name="email" class="w-full border rounded p-2 mb-4" required>

        <label class="block mb-2">Số điện thoại</label>
        <input type="text" name="phone" class="w-full border rounded p-2 mb-4" required>

        <label class="block mb-2">Username</label>
        <input type="text" name="username" class="w-full border rounded p-2 mb-4">

        <label class="block mb-2">Avatar (URL)</label>
        <input type="text" name="avatar" class="w-full border rounded p-2 mb-4">

        <label class="block mb-2">Mật khẩu</label>
        <input type="password" name="password" class="w-full border rounded p-2 mb-4" required>

        <label class="block mb-2">Vai trò</label>
        <select name="roles" class="w-full border rounded p-2 mb-4" required>
            <option value="admin">Admin</option>
            <option value="staff">Staff</option>
            <option value="customer">Customer</option>
        </select>

        <button type="submit" class="w-full bg-indigo-600 text-white py-2 rounded-lg hover:bg-indigo-700">
            Tạo tài khoản
        </button>
    </form>
</div>
@endsection