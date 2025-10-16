<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Mail; // ✅ เพิ่มบรรทัดนี้

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// ✅ คำสั่งใหม่สำหรับทดสอบส่งอีเมลผ่าน Mailtrap
Artisan::command('mail:test', function () {
    Mail::raw('ทดสอบส่งอีเมลผ่าน Mailtrap สำเร็จ!', function ($m) {
        $m->to('test@inbox.mailtrap.io')->subject('ทดสอบ Mailtrap SCIENQ NEWS');
    });

    $this->info('✅ อีเมลทดสอบถูกส่งไปยัง Mailtrap แล้ว!');
})->purpose('ทดสอบการส่งอีเมลผ่าน Mailtrap');
