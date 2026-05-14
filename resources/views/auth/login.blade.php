<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Đăng nhập Admin</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet"/>
</head>

<body class="bg-gradient-to-br from-indigo-500 via-purple-600 to-pink-500 min-h-screen flex items-center justify-center p-4">

  <!-- Card -->
  <div class="w-full max-w-md bg-white/90 backdrop-blur-xl rounded-2xl shadow-2xl p-8 border border-white/40">

    <!-- Logo -->
    <div class="flex justify-center mb-6">
      <div class="w-16 h-16 rounded-full bg-indigo-600 flex items-center justify-center text-white text-3xl font-bold shadow-lg">
        ĐH
      </div>
    </div>

    <!-- Title -->
    <h2 class="text-3xl font-extrabold text-center mb-6 text-indigo-700 drop-shadow-sm">
      🔐 Đăng nhập hệ thống
    </h2>

    <!-- Hiển thị lỗi -->
    @if ($errors->any())
      <div class="bg-red-100 text-red-700 text-sm p-3 rounded-lg mb-4 border border-red-300">
        <ul class="list-disc list-inside">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <!-- Form -->
    <form method="POST" action="{{ route('login') }}" class="space-y-5">
      @csrf

      <!-- Email -->
      <div>
        <label class="block text-sm font-semibold text-gray-700 mb-1">Email *</label>
        <div class="relative">
          <i class="fa-solid fa-envelope absolute left-3 top-3 text-gray-400"></i>
          <input type="email" name="email" required
                 class="w-full pl-10 pr-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 shadow-sm">
        </div>
      </div>

      <!-- Password -->
      <div>
        <label class="block text-sm font-semibold text-gray-700 mb-1">Mật khẩu *</label>
        <div class="relative">
          <i class="fa-solid fa-lock absolute left-3 top-3 text-gray-400"></i>
          <input type="password" name="password" required
                 class="w-full pl-10 pr-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 shadow-sm">
        </div>
      </div>

      <!-- Submit -->
      <button type="submit"
              class="w-full bg-indigo-600 text-white py-2.5 rounded-lg hover:bg-indigo-700 transition font-semibold flex items-center justify-center gap-2 shadow-md">
        <i class="fas fa-right-to-bracket"></i>
        <span>Đăng nhập</span>
      </button>
    </form>

    <!-- Link đăng ký -->
    <p class="text-sm text-center mt-5 text-gray-700">
      Chưa có tài khoản?
      <a href="{{ route('register') }}" class="text-indigo-600 font-semibold hover:underline">
        Đăng ký ngay
      </a>
    </p>

  </div>

</body>
</html>