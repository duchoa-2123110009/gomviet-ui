<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
    public function changePassword(Request $request)
{
    $request->validate([
        'email' => 'required|email',
        'old_password' => 'required|string',
        'new_password' => 'required|string|min:6',
    ]);

    $user = User::where('email', $request->email)
        ->where('password', sha1($request->old_password))
        ->first();

    if (!$user) {
        return response()->json([
            'status' => false,
            'message' => 'Mật khẩu cũ không đúng hoặc email không tồn tại.',
        ], 401);
    }

    // ✅ Kiểm tra mật khẩu mới có trùng mật khẩu cũ không
    if (sha1($request->new_password) === $user->password) {
        return response()->json([
            'status' => false,
            'message' => 'Mật khẩu mới không được trùng với mật khẩu cũ.',
        ], 400);
    }

    // ✅ Lưu mật khẩu mới
    $user->password = sha1($request->new_password);
    $user->save();

    return response()->json([
        'status' => true,
        'message' => 'Đổi mật khẩu thành công!',
        'user' => $user,
    ]);
}

    // Cập nhật ảnh đại diện
public function updateAvatar(Request $request, $id)
{
    $user = User::find($id);

    if (!$user) {
        return response()->json(['status' => false, 'message' => 'User not found'], 404);
    }

    $validator = Validator::make($request->all(), [
        'avatar' => 'required|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    if ($validator->fails()) {
        return response()->json(['status' => false, 'errors' => $validator->errors()], 422);
    }

    if ($request->hasFile('avatar')) {
        $file = $request->file('avatar');
        $path = $file->store('avatars', 'public');
        $user->avatar = $path;
        $user->save();

        return response()->json([
            'status' => true,
            'message' => 'Avatar updated successfully',
            'avatarUrl' => $path,
        ], 200);
    }

    return response()->json(['status' => false, 'message' => 'No image uploaded'], 400);
}





    public function register(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'name'     => 'required|string|max:255|unique:user,name',
                'email'    => 'nullable|email|unique:user,email',
                'phone'    => 'nullable|string|unique:user,phone',
                'password' => 'required|string|min:6',
            ]);

            if ($validator->fails()) {
                return response()->json(['status' => false, 'errors' => $validator->errors()], 422);
            }

            $user = new User();
            $user->name     = $request->name;
            $user->email    = $request->email;
            $user->phone    = $request->phone;
            $user->password = sha1($request->password); // SHA1 theo yêu cầu
            $user->save();

            return response()->json([
                'status'  => true,
                'message' => 'Register successful',
                'data'    => $user
            ], 201);
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'error' => $e->getMessage()], 500);
        }
    }

    // Login
    public function login(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'account'  => 'required|string',
                'password' => 'required|string'
            ]);

            if ($validator->fails()) {
                return response()->json(['status' => false, 'errors' => $validator->errors()], 422);
            }

            $password = sha1($request->password);

            $user = User::where(function ($query) use ($request) {
                $query->where('email', $request->account)
                      ->orWhere('phone', $request->account);
            })
            ->where('password', $password)
            ->first();

            if (!$user) {
                return response()->json(['status' => false, 'message' => 'Invalid credentials'], 401);
            }
return response()->json([
                'status'  => true,
                'message' => 'Login successful',
                'data'    => $user
            ]);
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'error' => $e->getMessage()], 500);
        }
    }
}
