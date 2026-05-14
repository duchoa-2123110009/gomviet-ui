<?php

namespace App\Http\Controllers\Api;

use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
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
    // Đăng ký
    public function register(Request $request)
{
    $validator = Validator::make($request->all(), [
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'phone' => 'required|string|unique:users',
        'password' => 'required|string|min:6|confirmed', // ✅ thêm confirmed
    ]);

    if ($validator->fails()) {
        return response()->json($validator->errors(), 422); // ✅ dùng 422
    }

    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'phone' => $request->phone,
        'username' => $request->email,
        'password' => Hash::make($request->password),
        'roles' => 'customer',
    ]);

    $token = auth('api')->login($user); // ✅ tạo token

    return response()->json([
        'message' => 'Đăng ký thành công',
        'access_token' => $token,
        'token_type' => 'bearer',
        'user' => $user
    ], 201);
}

    // Đăng nhập
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (!$token = Auth::guard('api')->attempt($credentials)) {
            return response()->json(['error' => 'Tài khoản hoặc mật khẩu không đúng'], 401);
        }

        return $this->respondWithToken($token);
    }
    
 
    // Lấy thông tin User
    public function profile()
{
    $user = Auth::guard('api')->user();

    if (!$user) {
        return response()->json([
            'message' => 'Unauthenticated'
        ], 401);
    }

    return response()->json([
        'user' => $user
    ], 200);
}



    // Đăng xuất
    public function logout()
    {
        Auth::guard('api')->logout();
        return response()->json(['message' => 'Đăng xuất thành công']);
    }

    // Cấu trúc trả về Token
    protected function respondWithToken($token)
    {
        return response()->json([
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => config('jwt.ttl') * 60,
            'user' => Auth::guard('api')->user()
        ]);
    }
    public function updateProfile(Request $request)
{
    $user = auth('api')->user();

    if (!$user) {
        return response()->json(['message' => 'Unauthenticated'], 401);
    }

    $request->validate([
        'name' => 'required|string|max:255',
        'phone' => 'nullable|string|max:20',
        'address' => 'nullable|string|max:255',
    ]);

    $user->update([
        'name' => $request->name,
        'phone' => $request->phone,
        'address' => $request->address,
    ]);


    return response()->json([
        'message' => 'Cập nhật thành công',
        'user' => $user
    ]);
}
public function changePassword(Request $request)
{
    $request->validate([
        'current_password' => 'required',
        'new_password' => 'required|min:6|confirmed',
    ]);

    $user = auth()->user();

    if (!\Hash::check($request->current_password, $user->password)) {
        return response()->json([
            'message' => 'Mật khẩu hiện tại không đúng'
        ], 400);
    }

    $user->update([
        'password' => bcrypt($request->new_password)
    ]);

    return response()->json([
        'message' => 'Đổi mật khẩu thành công'
    ]);
}

}
