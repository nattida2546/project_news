<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Auth;

class ChangePasswordController extends Controller
{
    public function showChangeForm()
    {
        return view('auth.passwords.change'); // สร้าง blade ตามตัวอย่างข้างล่าง
    }

    public function update(Request $request)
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

        // (ตัวเลือก) ลงชื่อออกจาก session ปัจจุบัน/อุปกรณ์อื่น ๆ
        // ถ้าต้องการ logout อุปกรณ์อื่น ให้ใช้ Auth::logoutOtherDevices($request->input('password'));
        // ต้อง import Auth ข้างบนแล้ว

        // regenerate session เพื่อความปลอดภัย
        $request->session()->regenerate();

        return redirect()->route('password.change')->with('status', 'เปลี่ยนรหัสผ่านเรียบร้อยแล้ว');
    }
}
