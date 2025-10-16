<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;

class TestMailController extends Controller
{
    public function sendTestMail()
    {
        try {
            Mail::raw('ทดสอบการส่งอีเมลจากระบบข่าวประชาสัมพันธ์ KU', function ($message) {
                $message->to('nattida.phe@gmail.com')
                        ->subject('✅ ทดสอบอีเมลจาก Laravel');
            });

            return back()->with('success', '✅ ส่งอีเมลสำเร็จแล้ว');
        } catch (\Exception $e) {
            return back()->with('error', '❌ ส่งไม่สำเร็จ: ' . $e->getMessage());
        }
    }
}
