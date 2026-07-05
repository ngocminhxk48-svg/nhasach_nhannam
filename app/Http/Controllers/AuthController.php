<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Hiển thị form login
    public function showLogin() {
        return view('login');
    }

    // Xử lý login
    public function login(Request $request) {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            // Đăng nhập thành công
            return redirect()->intended('/');
        }
        return back()->withErrors(['email' => 'Sai tài khoản hoặc mật khẩu!']);
    }

    // Đăng xuất
    public function logout() {
        Auth::logout();
        return redirect('/');
    }
}