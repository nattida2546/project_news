<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // แสดงฟอร์ม Login
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // จัดการ Login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user = Auth::user();

            switch ($user->role) {
                case 'admin':
                    return redirect()->route('admin.dashboard');
                case 'employee':
                    return redirect()->route('employee.dashboard');
                case 'dean':
                    return redirect()->route('dean.dashboard');
                default:
                    // ถ้า role ไม่ถูกต้อง → logout แล้วกลับไป login
                    Auth::logout();
                    return redirect()->route('login')
                        ->withErrors(['email' => 'สิทธิ์การใช้งานไม่ถูกต้อง']);
            }
        }

        return back()->withErrors([
            'email' => 'อีเมลหรือรหัสผ่านไม่ถูกต้อง',
        ])->onlyInput('email');
    }

    // จัดการ Logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
