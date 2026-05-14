<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::paginate(10);
        return view('user.index', compact('users'));
    }

   public function create()
{
    $users = User::all(); // hoặc paginate
    return view('user.create', compact('users'));
}

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'phone'    => 'required|string|unique:users,phone',
            'username' => 'nullable|string|unique:users,username',
            'avatar'   => 'nullable|string',
            'password' => 'required|string|min:6',
        ]);

        User::create([
            'name'       => $request->name,
            'email'      => $request->email,
            'phone'      => $request->phone,
            'username'   => $request->username,
            'avatar'     => $request->avatar,
            'password'   => Hash::make($request->password),
            'roles'      => $request->roles, // ✅ Tự động gán admin
            'created_by' => auth()->id() ?? 1,
        ]);

        return redirect()->route('users.index')->with('success', 'Thêm người dùng thành công!');
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('user.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email,' . $user->id,
            'phone'    => 'required|string|unique:users,phone,' . $user->id,
            'username' => 'nullable|string|unique:users,username,' . $user->id,
            'avatar'   => 'nullable|string',
            'password' => 'nullable|string|min:6',
        ]);

        $data = $request->only(['name', 'email', 'phone', 'username', 'avatar']);

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $data['updated_by'] = auth()->id() ?? 1;

        $user->update($data);

        return redirect()->route('users.index')->with('success', 'Cập nhật người dùng thành công!');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('users.index')->with('success', 'Xoá người dùng thành công!');
    }
}