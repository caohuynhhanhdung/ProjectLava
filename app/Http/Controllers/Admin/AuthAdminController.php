<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthAdminController extends Controller
{

    // FORM ĐĂNG KÝ ADMIN
    public function showRegister()
    {
        return view('admin.auth.register');
    }

    // ĐĂNG KÝ ADMIN
    public function register(Request $req)
    {
        User::create([
            'name' => $req->name,
            'email' => $req->email,
            'phone' => $req->phone,
            'password' => Hash::make($req->password),
            'role' => 'admin'
        ]);

        return redirect('/admin/login');
    }

    // FORM LOGIN
    public function showLogin()
    {
        return view('admin.auth.login');
    }

    // LOGIN ADMIN
    public function login(Request $req)
    {

        if (Auth::attempt([
            'email' => $req->email,
            'password' => $req->password,
            'role' => 'admin',
        ])) {
            log_activity(
                'Đăng nhập hệ thống',
                'ri-login-box-line',
                'green'
            );
            return redirect('/admin/dashboard');
        }

        return back()->withErrors(['login' => 'Sai thông tin đăng nhập']);
    }

    // LOGOUT ADMIN
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
