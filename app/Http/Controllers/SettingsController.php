<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class SettingsController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        return view('main.settings', compact('user'));
    }

    /* Đổi Avatar */
    public function updateAvatar(Request $request)
    {
        $request->validate([
            'avatar' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048', // Giới hạn 2MB
        ]);

        $user = Auth::user();

        if ($request->hasFile('avatar')) {
            // 1. Xóa ảnh cũ nếu tồn tại (tránh rác server)
            if ($user->avatar) {
                if (Storage::disk('public')->exists($user->avatar)) {
                    Storage::disk('public')->delete($user->avatar);
                }
            }

            // 2. Lưu ảnh mới vào thư mục public/avatars
            $path = $request->file('avatar')->store('avatars', 'public');

            // 3. Cập nhật đường dẫn vào database
            $user->avatar = $path;
            $user->save();

            // 4. Log hành động
            if (function_exists('log_activity')) {
                log_activity('Đã cập nhật ảnh đại diện', 'bi-image', 'blue');
            }

            return back()->with('success', 'Đã cập nhật ảnh đại diện thành công!');
        }

        return back()->withErrors(['avatar' => 'Không thể tải ảnh lên.']);
    }

    /* Đổi tên */
    public function updateName(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255'
        ]);

        $user = Auth::user();
        $user->name = $request->name;
        $user->save();

        return back()->with('success', 'Đã cập nhật tên hiển thị');
    }

    /* Đổi mật khẩu */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:6|confirmed'
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors([
                'current_password' => 'Mật khẩu hiện tại không đúng'
            ]);
        }

        $user->password = Hash::make($request->new_password);
        $user->save();

        return back()->with('success', 'Đã đổi mật khẩu thành công');
    }

    /* Reset về mặc định */
    public function resetPassword()
    {
        $user = Auth::user();
        $user->password = Hash::make('Abc123');
        $user->save();

        return back()->with('success', 'Mật khẩu đã được reset về Abc123');
    }
}
