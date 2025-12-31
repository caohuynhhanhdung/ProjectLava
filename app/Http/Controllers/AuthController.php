<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Hiển thị form đăng nhập
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // Hiển thị form đăng ký
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    // Xử lý form đăng nhập
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($request->only('email', 'password'))) {
            $user = Auth::user();

            \App\Models\User::where('id', Auth::id())->update([
                'last_login_at' => now()
            ]);

            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            $request->session()->regenerate();
            return redirect('/home');
        }

        return back()->withErrors([
            'email' => 'Thông tin đăng nhập không chính xác'
        ])->onlyInput('email');
    }

    // Xử lý form đăng ký
    public function register(Request $request)
    {
        $request->validate([
            'name'   => 'required|string|max:255',
            'email'  => 'required|email|unique:users,email',
            'phone'  => 'required|string|min:9|max:10',
            'password' => 'required|min:6|confirmed'
        ]);

        $data = $request->only('name', 'email', 'phone');
        $data['password'] = Hash::make($request->password);

        $user = User::create($data);

        Auth::login($user);
        return redirect('/home');
    }

    // Xử lý logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
