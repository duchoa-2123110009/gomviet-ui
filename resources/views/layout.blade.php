<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>@yield('title', 'Trang Quản Lý - Dashboard')</title>

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

    <!-- Font Awesome & Toastr -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
          crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.4/toastr.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.4/toastr.css" />

    <style>
        * { box-sizing: border-box; }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: rgba(139, 92, 246, 0.3); border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: rgba(139, 92, 246, 0.5); }

        /* Glassmorphism Effect */
        .glass {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        /* Sidebar Background */
        .sidebar-bg {
            background: linear-gradient(180deg, #1e1b4b 0%, #312e81 50%, #4c1d95 100%);
            position: relative;
            overflow: hidden;
        }

        .sidebar-bg::before {
            content: '';
            position: absolute;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(139, 92, 246, 0.1) 0%, transparent 70%);
            animation: rotate 20s linear infinite;
            top: -50%;
            left: -50%;
        }

        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        /* Sidebar Items */
        .sidebar-item {
            position: relative;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            color: rgba(255, 255, 255, 0.7);
            border-left: 3px solid transparent;
            z-index: 1;
        }

        .sidebar-item:hover {
            background: rgba(139, 92, 246, 0.2);
            color: white;
            transform: translateX(8px);
            border-left-color: #a78bfa;
        }

        .sidebar-active {
            background: linear-gradient(90deg, rgba(139, 92, 246, 0.3), transparent);
            color: white;
            border-left-color: #c4b5fd;
            font-weight: 600;
        }

        .sidebar-item i {
            transition: all 0.3s ease;
        }

        .sidebar-item:hover i {
            transform: scale(1.2) rotate(5deg);
        }

        /* Logo Animation */
        .logo-container {
            position: relative;
        }

        .logo-glow {
            position: absolute;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle, rgba(139, 92, 246, 0.4), transparent);
            border-radius: 50%;
            animation: pulse 2s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); opacity: 0.5; }
            50% { transform: scale(1.2); opacity: 0.8; }
        }

        .logo-badge {
            position: relative;
            z-index: 1;
            background: linear-gradient(135deg, #8b5cf6, #ec4899);
            box-shadow: 0 10px 30px rgba(139, 92, 246, 0.5);
        }

        /* Header Enhancement */
        .header-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            box-shadow: 0 4px 20px rgba(102, 126, 234, 0.3);
        }

        /* Search Bar */
        .search-bar {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: all 0.3s ease;
        }

        .search-bar:focus {
            background: rgba(255, 255, 255, 0.15);
            border-color: rgba(255, 255, 255, 0.3);
            box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.3);
        }

        /* Logout Button */
        .btn-logout {
            background: rgba(239, 68, 68, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(239, 68, 68, 0.3);
            transition: all 0.3s ease;
        }

        .btn-logout:hover {
            background: rgba(239, 68, 68, 0.9);
            border-color: #ef4444;
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(239, 68, 68, 0.4);
        }

        /* Content Background */
        .content-bg {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        }

        /* Stats Cards */
        .stat-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
        }

        /* Footer */
        .footer-dark {
            background: linear-gradient(90deg, #1e1b4b, #312e81);
            color: rgba(255, 255, 255, 0.7);
        }

        /* Notification Badge */
        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            width: 18px;
            height: 18px;
            background: linear-gradient(135deg, #ef4444, #dc2626);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
            font-weight: bold;
            color: white;
            animation: bounce 1s ease-in-out infinite;
        }

        @keyframes bounce {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }
    </style>
    @yield('header')
</head>
<body class="bg-gray-50 text-gray-800 font-sans antialiased">
<div class="flex h-screen">

    <!-- Sidebar -->
    <aside class="basis-64 sidebar-bg flex flex-col relative z-10">
        <!-- Logo -->
        <div class="flex items-center gap-4 mb-10 px-6 pt-8">
            <div class="logo-container">
                <div class="logo-glow"></div>
                
            </div>
            <div>
                <h1 class="text-xl font-bold text-white tracking-wide">Đức Hòa</h1>
                <p class="text-xs text-purple-300 font-medium">Workshop Studio</p>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 px-3 overflow-y-auto">
            <ul class="space-y-2 text-sm">
                <li>
                    <a href="{{ route('dashboard') }}" 
                       class="sidebar-item flex items-center gap-4 rounded-lg px-4 py-3">
                        <i class="fas fa-tachometer-alt w-5 text-lg"></i>
                        <span class="font-medium">Bảng điều khiển</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('product.index') }}" 
                       class="sidebar-item flex items-center gap-4 rounded-lg px-4 py-3">
                        <i class="fas fa-box w-5 text-lg"></i>
                        <span class="font-medium">Sản phẩm</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('category.index') }}" 
                       class="sidebar-item flex items-center gap-4 rounded-lg px-4 py-3">
                        <i class="fas fa-list-ul w-5 text-lg"></i>
                        <span class="font-medium">Danh mục</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('banner.index') }}" 
                       class="sidebar-item flex items-center gap-4 rounded-lg px-4 py-3">
                        <i class="fas fa-image w-5 text-lg"></i>
                        <span class="font-medium">Banner</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('users.index') }}" 
                       class="sidebar-item flex items-center gap-4 rounded-lg px-4 py-3">
                        <i class="fas fa-user-friends w-5 text-lg"></i>
                        <span class="font-medium">Thành viên</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('workshops.index') }}" 
                       class="sidebar-item flex items-center gap-4 rounded-lg px-4 py-3">
                        <i class="fas fa-chalkboard-teacher w-5 text-lg"></i>
                        <span class="font-medium">Workshop</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('materials.index') }}" 
                       class="sidebar-item flex items-center gap-4 rounded-lg px-4 py-3">
                        <i class="fas fa-cubes w-5 text-lg"></i>
                        <span class="font-medium">Vật liệu</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('bookings.index') }}" 
                       class="sidebar-item flex items-center gap-4 rounded-lg px-4 py-3 relative">
                        <i class="fas fa-calendar-check w-5 text-lg"></i>
                        <span class="font-medium">Đặt chỗ</span>
                        <span class="notification-badge">12</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('inventory.index') }}" 
                       class="sidebar-item flex items-center gap-4 rounded-lg px-4 py-3">
                        <i class="fas fa-warehouse w-5 text-lg"></i>
                        <span class="font-medium">Kho & Nhật ký</span>
                    </a>
                </li>
            </ul>
        </nav>

        <!-- Sidebar Footer -->
        <div class="mt-auto px-6 py-6 glass rounded-t-3xl">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 rounded-full bg-gradient-to-r from-purple-400 to-pink-400 flex items-center justify-center text-white font-bold">
                    A
                </div>
                <div class="flex-1">
                    <p class="text-sm font-semibold text-white">Admin User</p>
                    <p class="text-xs text-purple-300">admin@duchoa.vn</p>
                </div>
            </div>
            <p class="text-xs text-purple-300 text-center mt-4">© 2025 Workshop Manager v2.0</p>
        </div>
    </aside>

    <!-- Main content -->
    <main class="flex-1 flex flex-col">
        <!-- Header -->
        <header class="header-gradient px-8 py-4 flex items-center justify-between shadow-xl">
            <div class="flex items-center gap-6 flex-1">
                <h2 class="text-2xl font-bold text-white">@yield('page-title', 'Dashboard')</h2>
                
                <!-- Search Bar -->
                <div class="flex-1 max-w-xl relative">
                    <input type="text" 
                           placeholder="Tìm kiếm..." 
                           class="search-bar w-full px-4 py-2.5 rounded-xl text-white placeholder-gray-300 outline-none">
                    <i class="fas fa-search absolute right-4 top-1/2 transform -translate-y-1/2 text-white opacity-50"></i>
                </div>
            </div>

            <div class="flex items-center gap-4">
                <!-- Notifications -->
                <button class="glass w-10 h-10 rounded-xl flex items-center justify-center text-white hover:bg-white/10 transition relative">
                    <i class="fas fa-bell"></i>
                    <span class="notification-badge">17</span>
                </button>

                <!-- Logout -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="btn-logout flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold text-white">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Đăng xuất</span>
                    </button>
                </form>
            </div>
        </header>

        <!-- Content -->
        <section class="flex-1 p-8 overflow-y-auto content-bg">
            @yield('content')
        </section>

        <!-- Footer -->
        <footer class="footer-dark px-8 py-4 shadow-inner">
            <div class="flex items-center justify-between text-sm">
                <div class="flex items-center gap-2">
                    <i class="fas fa-fire text-orange-400"></i>
                    <span>Hệ thống quản lý Workshop Gốm - Đức Hòa</span>
                </div>
                <div class="flex items-center gap-6 text-xs">
                    <span><i class="fas fa-clock mr-2"></i><span id="current-time"></span></span>
                    <span><i class="fas fa-signal mr-2"></i>System Online</span>
                </div>
            </div>
        </footer>
    </main>
</div>

<script>
    // Highlight active menu
    const currentPath = window.location.pathname;
    document.querySelectorAll('.sidebar-item').forEach(el => {
        const href = el.getAttribute('href');
        if (href && (currentPath === href || currentPath.startsWith(href + '/'))) {
            el.classList.add('sidebar-active');
        }
    });

    // Update time
    function updateTime() {
        const now = new Date();
        const timeStr = now.toLocaleTimeString('vi-VN', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
        const timeEl = document.getElementById('current-time');
        if (timeEl) timeEl.textContent = timeStr;
    }
    updateTime();
    setInterval(updateTime, 1000);
</script>

@yield('footer')
@include('notifications')
</body>
</html