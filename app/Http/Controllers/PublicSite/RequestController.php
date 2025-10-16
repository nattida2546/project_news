<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\RequestForm;

class RequestController extends Controller
{
    // ฟอร์มเขียนคำร้อง
    public function create($deanId)
    {
        $dean = \App\Models\Employee::find($deanId);
        return view('public.requests.create', compact('dean'));
    }

    // บันทึกคำร้อง
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'email'       => 'required|email',
            'dean_id'     => 'required|exists:employees,id',
        ]);

        RequestForm::create([
            'title'       => $validated['title'],
            'description' => $validated['description'] ?? null,
            'email'       => $validated['email'],
            'status'      => 'pending',
            'user_id'     => null, // ผู้ใช้ทั่วไป
            'request_date'=> now(),
        ]);

        return redirect()->route('public.request-success')
                         ->with('success', 'ส่งคำร้องเรียบร้อยแล้ว!');
    }
}
