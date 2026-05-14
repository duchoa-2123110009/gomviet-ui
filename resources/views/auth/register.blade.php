<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Đăng ký Admin</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet"/>
</head>
<body class="bg-gradient-to-r from-green-400 to-teal-500 min-h-screen flex items-center justify-center">

  <!-- Card -->
  <div class="w-full max-w-sm bg-white rounded-xl shadow-lg p-8">
    <!-- Logo -->
    <div class="flex justify-center mb-6">
      <div class="w-14 h-14 rounded-full bg-green-600 flex items-center justify-center text-white text-2xl font-bold">
        ĐH
      </div>
    </div>

    <h2 class="text-2xl font-bold text-center mb-6 text-green-700">
      📝 Đăng ký Tài khoản
    </h2>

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

    <!-- Form -->
    <form method="POST" action="{{ route('admin.register') }}" class="space-y-4">
      @csrf
      <input type="hidden" name="role" value="admin">
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Tên *</label>
        <input type="text" name="name" required
               class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Email *</label>
        <input type="email" name="email" required
               class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Số điện thoại *</label>
        <input type="text" name="phone" required
               class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Mật khẩu *</label>
        <input type="password" name="password" required
               class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Xác nhận mật khẩu *</label>
        <input type="password" name="password_confirmation" required
               class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
      </div>

      <button type="submit"
              class="w-full bg-green-600 text-white py-2 rounded-md hover:bg-green-700 transition font-semibold flex items-center justify-center gap-2">
        <i class="fas fa-user-plus"></i>
        <span>Đăng ký</span>
      </button>
    </form>

    <!-- Link đăng nhập -->
    <p class="text-sm text-center mt-4 text-gray-600">
      Đã có tài khoản?
      <a href="{{ route('login') }}" class="text-green-600 hover:underline">Đăng nhập</a>
    </p>
  </div>

</body>
</html>