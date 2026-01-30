<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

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

    //
    // === ฟังก์ชันใหม่: เปลี่ยนรหัสผ่าน (ผู้ใช้ล็อกอินแล้ว) ===
    //

    // แสดงฟอร์มเปลี่ยนรหัสผ่าน
    public function showChangeForm()
    {
        return view('auth.passwords.change'); // สร้าง Blade ตามตัวอย่างด้านล่าง
    }

    // จัดการเปลี่ยนรหัสผ่าน
    public function changePassword(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'current_password' => ['required'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ], [
            'current_password.required' => 'กรุณากรอกรหัสผ่านปัจจุบัน',
            'password.required' => 'กรุณากรอกรหัสผ่านใหม่',
            'password.confirmed' => 'การยืนยันรหัสผ่านไม่ตรงกัน',
        ]);

        // ตรวจสอบรหัสผ่านปัจจุบัน
        if (! Hash::check($request->input('current_password'), $user->password)) {
            return back()->withErrors(['current_password' => 'รหัสผ่านปัจจุบันไม่ถูกต้อง']);
        }

        // อัปเดตรหัสผ่าน
        $user->password = Hash::make($request->input('password'));
        $user->save();

        // (ถ้าต้องการ) ล็อกเอาท์ session อื่น ๆ:
        // Auth::logoutOtherDevices($request->input('password'));

        // regen session เพื่อความปลอดภัย
        $request->session()->regenerate();

        return redirect()->route('password.change')->with('status', 'เปลี่ยนรหัสผ่านเรียบร้อยแล้ว');
    }
}
