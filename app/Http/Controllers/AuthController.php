<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthController extends Controller
{
    // Đăng nhập Staff
    public function staffLogin(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:6',
        ]);

        $credentials = $request->only('email', 'password');

        if (!$token = Auth::guard('api')->attempt($credentials)) {
            return response()->json(['message' => 'Email hoặc mật khẩu không đúng!'], 401);
        }

        $user = Auth::guard('api')->user();

        // Chỉ cho phép staff hoặc admin
        if (!in_array($user->roles, ['staff', 'admin'])) {
            Auth::guard('api')->logout();
            return response()->json(['message' => 'Bạn không có quyền đăng nhập Staff Panel!'], 403);
        }

        return response()->json([
            'message' => 'Đăng nhập Staff thành công',
            'access_token' => $token,
            'token_type' => 'bearer',
            'user' => $user
        ], 200);
    }

    // Đăng ký API (UI người dùng)
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|unique:users,phone',
            'password' => 'required|confirmed|min:6',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => bcrypt($request->password),
            'roles' => 'customer'
        ]);

        $token = Auth::guard('api')->login($user);

        return response()->json([
            'message' => 'Đăng ký thành công',
            'access_token' => $token,
            'token_type' => 'bearer',
            'user' => $user
        ], 201);
    }

    // Đăng nhập Admin Panel (web)
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (auth()->attempt($credentials)) {
            if (auth()->user()->roles !== 'admin') {
                auth()->logout();
                return back()->withErrors([
                    'email' => 'Chỉ có admin mới được đăng nhập hệ thống!'
                ]);
            }
            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors([
            'email' => 'Email hoặc mật khẩu không đúng!'
        ]);
    }

    // Đăng ký từ Admin Panel
    public function registerAdmin(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|unique:users,phone',
            'password' => 'required|confirmed|min:6',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => bcrypt($request->password),
            'roles' => 'admin'
        ]);

        Auth::login($user);

        return redirect()->route('admin.dashboard');
    }

    // API: lấy thông tin user
    public function profile()
    {
        $user = Auth::guard('api')->user();

        if (!$user) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        return response()->json(['user' => $user], 200);
    }
     public function webLogout(Request $request)
    {
        Auth::logout(); // web guard
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }

    // API: logout
    // public function logout()
    // {
    //     Auth::guard('api')->logout();
    //     return response()->json(['message' => 'Đăng xuất thành công']);
    // }
}