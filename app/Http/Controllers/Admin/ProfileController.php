<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function show()
    {
        $user = Auth::user(); // Lấy thông tin user hiện tại
        $activities = DB::table('admin_activity_logs')
        ->where('user_id', $user->id)
        ->orderByDesc('created_at')
        ->limit(5)
        ->get();

        return view('admin.profile', compact('user', 'activities'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
        ]);

        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
        }

        // Cập nhật trực tiếp bằng query builder
        DB::table('users')
            ->where('id', $user->id)
            ->update([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'updated_at' => now(), // luôn cập nhật timestamp
            ]);
        log_activity(
            'Cập nhật thông tin cá nhân',
            'ri-user-settings-line',
            'blue'
        );

        // Lấy lại thông tin user sau khi update
        $user = DB::table('users')->where('id', $user->id)->first();

        return response()->json([
            'success' => true,
            'user' => $user
        ]);
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|string',
            'new_password'     => 'required|string|min:6|confirmed',
        ]);

        // Lấy admin đang đăng nhập
        $user = Auth::user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated'
            ], 401);
        }

        // 1️⃣ Lấy password hiện tại từ DB (đảm bảo là dữ liệu mới nhất)
        $currentUser = DB::table('users')
            ->where('id', $user->id)
            ->first();

        if (!$currentUser) {
            return response()->json([
                'success' => false,
                'message' => 'User không tồn tại'
            ], 404);
        }

        // 2️⃣ Check mật khẩu hiện tại
        if (!Hash::check($request->current_password, $currentUser->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Mật khẩu hiện tại không đúng'
            ], 422);
        }

        // 3️⃣ Update mật khẩu mới bằng Query Builder
        DB::table('users')
            ->where('id', $user->id)
            ->update([
                'password'   => Hash::make($request->new_password),
                'updated_at' => now(),
            ]);

        return response()->json([
            'success' => true,
            'message' => 'Đổi mật khẩu thành công'
        ]);
    }

    public function uploadAvatar(Request $request)
    {
        $request->validate([
            'avatar' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $user = Auth::user();

        // Xóa avatar cũ nếu có
        if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
            Storage::disk('public')->delete($user->avatar);
        }

        // Lưu avatar mới
        $path = $request->file('avatar')->store('avatars', 'public');

        DB::table('users')
            ->where('id', $user->id)
            ->update([
                'avatar' => $path,
                'updated_at' => now(),
            ]);

        // log hoạt động
        log_activity(
            'Cập nhật ảnh đại diện',
            'ri-image-edit-line',
            'blue'
        );

        return response()->json([
            'success' => true,
            'avatar' => asset('storage/' . $path)
        ]);
    }
}
