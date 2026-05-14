<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BannerController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WorkshopController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\InventoryLogController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PaymentController;

// ====================== AUTH ======================

// Trang login admin (web form)
Route::get('/login', function () {
    return view('auth.login'); // tạo file resources/views/auth/login.blade.php
})->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

// Trang register customer (web form)
Route::get('/register', function () {
    return view('auth.register'); // tạo file resources/views/auth/register.blade.php
})->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');

// Trang register admin (web form)
Route::get('/admin/register', function () {
    return view('auth.admin-register'); // tạo file resources/views/auth/admin-register.blade.php
})->name('admin.register.form');
Route::post('/admin/register', [AuthController::class, 'registerAdmin'])->name('admin.register');

// Logout
// Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::post('/logout', [AuthController::class, 'webLogout'])->name('logout');

// ====================== BACKEND (chỉ khi đăng nhập) ======================
Route::middleware('auth')->group(function () {
    Route::get('/admin', function () {
        return view('layout');
    })->name('admin.dashboard');

    Route::resource('users', UserController::class);
    Route::resource('workshops', WorkshopController::class);
    Route::resource('materials', MaterialController::class);
    Route::resource('bookings', BookingController::class);
    Route::resource('inventory', InventoryLogController::class);
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Banner
    Route::prefix('banner')->group(function () {
        Route::get('/', [BannerController::class, 'index'])->name('banner.index');
        Route::get('/create', [BannerController::class, 'create'])->name('banner.create');
        Route::post('/store', [BannerController::class, 'store'])->name('banner.store');
        Route::get('/edit/{id}', [BannerController::class, 'edit'])->name('banner.edit');
        Route::post('/update/{id}', [BannerController::class, 'update'])->name('banner.update');
        Route::get('/show/{id}', [BannerController::class, 'show'])->name('banner.show');
        Route::delete('/destroy/{id}', [BannerController::class, 'destroy'])->name('banner.destroy');
    });

    // Category
    Route::prefix('category')->group(function () {
        Route::get('/', [CategoryController::class, 'index'])->name('category.index');
        Route::get('/create', [CategoryController::class, 'create'])->name('category.create');
        Route::post('/store', [CategoryController::class, 'store'])->name('category.store');
        Route::get('/edit/{id}', [CategoryController::class, 'edit'])->name('category.edit');
        Route::post('/update/{id}', [CategoryController::class, 'update'])->name('category.update');
        Route::get('/show/{id}', [CategoryController::class, 'show'])->name('category.show');
        Route::delete('/destroy/{id}', [CategoryController::class, 'destroy'])->name('category.destroy');
    });

    // Payment
    Route::get('/payment/{id}', [PaymentController::class, 'show'])->name('payment.show');
    Route::post('/payment/{id}', [PaymentController::class, 'process'])->name('payment.process');

    // Order
    Route::prefix('order')->group(function () {
        Route::get('/', [OrderController::class, 'index'])->name('order.index');
        Route::get('/create', [OrderController::class, 'create'])->name('order.create');
        Route::post('/store', [OrderController::class, 'store'])->name('order.store');
        Route::get('/detail/{id}', [OrderController::class, 'detail'])->name('order.detail');
        Route::post('/update/{id}', [OrderController::class, 'update'])->name('order.update');
        Route::get('/show/{id}', [OrderController::class, 'show'])->name('order.show');
        Route::delete('/destroy/{id}', [OrderController::class, 'destroy'])->name('order.destroy');
    });

    // Product
    Route::prefix('product')->group(function () {
        Route::get('/', [ProductController::class, 'index'])->name('product.index');
        Route::get('/create', [ProductController::class, 'create'])->name('product.create');
        Route::post('/store', [ProductController::class, 'store'])->name('product.store');
        Route::get('/edit/{id}', [ProductController::class, 'edit'])->name('product.edit');
        Route::post('/update/{id}', [ProductController::class, 'update'])->name('product.update');
        Route::get('/show/{id}', [ProductController::class, 'show'])->name('product.show');
        Route::delete('/destroy/{id}', [ProductController::class, 'destroy'])->name('product.destroy');
        Route::delete('/products/bulk-delete', [ProductController::class, 'bulkDestroy'])->name('product.bulkDestroy');
    });
    Route::get('/vnpay/return', [BookingController::class, 'vnpayReturn'])->name('vnpay.return');
});