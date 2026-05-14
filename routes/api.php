<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// ✅ Import đầy đủ controller API

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BannerController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\WorkshopController;
use App\Http\Controllers\Api\MaterialController;
use App\Http\Controllers\Api\InventoryLogController;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\Staff\BookingController as StaffBooking;
use App\Http\Controllers\Api\Staff\WorkshopController as StaffWorkshop;
use App\Http\Controllers\VnpayController;
// ✅ Auth API
Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
    Route::post('logout', [AuthController::class, 'logout']);
});
Route::middleware('auth:api')->group(function () {  
    Route::get('/auth/profile',
    [AuthController::class, 'profile']);
        Route::put('/auth/update-profile', [AuthController::class, 'updateProfile']);
    Route::put('/auth/change-password', [AuthController::class, 'changePassword']);
});

// ✅ Banner API
Route::get('banner-list', [BannerController::class, 'list']);

// ✅ Category API
Route::get('category-list', [CategoryController::class, 'list']);

// ✅ Product API
Route::get('product-list', [ProductController::class, 'list']);
Route::get('product-row/{id}', [ProductController::class, 'row']);
Route::get('product-featured', [ProductController::class, 'featured']);
Route::get('product-popular', [ProductController::class, 'popular']);
Route::get('products/top-viewed', [ProductController::class, 'topViewed']);
Route::get('product-related/{id}', [ProductController::class, 'related']);

// ✅ Order API
Route::get('order-list/{userid}', [OrderController::class, 'list']);

// ✅ User API
Route::get('user-row', [UserController::class, 'row']);
Route::get('user-row/{id}', [UserController::class, 'row']);

Route::get('workshop-list', [WorkshopController::class, 'list']);
Route::get('workshop-row/{id}', [WorkshopController::class, 'row']);


Route::post('/bookings', [BookingController::class, 'storeAdmin']);
Route::middleware('auth:api')->post('/booking', [BookingController::class, 'store']);
Route::put('/booking/{id}/status', [BookingController::class, 'updateStatus']);
Route::post('/auth/staff-login', [AuthController::class, 'staffLogin']);
Route::get('/booking/find/{phone}', [BookingController::class, 'findByPhone']);
Route::post('/booking/confirm', [BookingController::class, 'confirm']);
// Route::middleware('auth:api')->post('/booking-vnpay', [BookingController::class, 'bookingAndPayVnpay']);
// Route::post('/booking-vnpay', [BookingController::class, 'bookAndPay']);
// Route::get('/vnpay/return', [VnpayController::class, 'returnPayment']);
// Route::post('/booking-vnpay', [BookingController::class, 'bookAndPay']);
// Route::get('/vnpay/return', [VnpayController::class, 'returnPayment']);
// Route::post('/vnpay/ipn', [VnpayController::class, 'ipnPayment']);
Route::post('/booking-vnpay', [BookingController::class, 'bookAndPay']);
Route::get('/vnpay/return', [BookingController::class, 'vnpayReturn'])
    ->name('vnpay.return');
