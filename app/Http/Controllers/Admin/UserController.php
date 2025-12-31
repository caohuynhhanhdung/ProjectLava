<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin\User;
use Illuminate\Support\Facades\Hash;
use App\Services\NotificationService;

class UserController extends Controller
{
    // ================== LIST ==================
    public function index()
    {
        $users = User::where('role', 'user')
            ->orderBy('id', 'asc')
            ->get();

        return view('admin.users', [
            'users' => $users,
            'totalUsers' => $users->count(),
            'activeUsers' => $users->where('is_active', 1)->count(),
            'lockedUsers' => $users->where('is_active', 0)->count(),
        ]);
    }

    // ================== STORE ==================
    public function store(Request $request)
    {
        $request->validate([
            'name'  => 'required',
            'email' => 'required|email|unique:users',
            'phone' => 'required',
            'password' => 'required|min:6'
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'role' => 'user',
            'is_active' => 1
        ]);

        NotificationService::create([
            'type' => 'user',
            'title' => 'Người dùng mới',
            'message' => "Người dùng {$request->email} vừa đăng ký",
            'icon' => 'ri-user-add-line',
            'color' => 'blue',
        ]);

        log_activity(
            'Thêm người dùng mới',
            'ri-user-add-line',
            'green'
        );

        return redirect()->route('admin.users')
            ->with('success', 'Đã thêm user');
    }

    // ================== UPDATE ==================
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'email' => "required|email|unique:users,email,$id",
            'phone' => 'required'
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
        ]);

        return redirect()->back()->with('success', 'Đã cập nhật');
    }

    // ================== RESET PASS ==================
    public function reset($id)
    {
        $user = User::findOrFail($id);

        $user->update([
            'password' => Hash::make('Abc123')
        ]);

        return redirect()->back()
            ->with('success', 'Reset mật khẩu về: Abc123');
    }

    // ================== TOGGLE ==================
    public function toggle($id)
    {
        $user = User::findOrFail($id);

        $user->update([
            'is_active' => !$user->is_active
        ]);

        return redirect()->back();
    }

    // ================== DELETE ==================
    public function delete($id)
    {
        User::findOrFail($id)->delete();

        return redirect()->back();
    }
}
