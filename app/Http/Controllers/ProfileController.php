<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; 
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    
    public function show()
    {
        $employee = Auth::guard('employees')->user(); 

        if (!$employee) {
            return redirect()->route('login')->withErrors('ไม่พบข้อมูลผู้ใช้');
        }

        return view('profile.show', compact('employee'));
    }

    public function edit()
    {
        $employee = Auth::guard('employees')->user(); 

        if (!$employee) {
            return redirect()->route('login');
        }

        return view('profile.edit', compact('employee'));
    }

    public function update(Request $request)
    {
        // ⭐️ แก้ไข: ระบุ Guard 'employees'
        $employee = Auth::guard('employees')->user(); 

        if (!$employee) {
            return redirect()->route('login');
        }

        $request->validate([
            'firstname' => 'required|string|max:100',
            'lastname'  => 'required|string|max:100',
            'email'     => 'required|email|unique:employees,email,' . $employee->id, 
            'phone'     => 'nullable|string|max:20',
            'profile_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $employee->firstname = $request->firstname;
        $employee->lastname  = $request->lastname;
        $employee->email     = $request->email;
        $employee->phone     = $request->phone;
        
        if ($request->hasFile('profile_image')) {
            if ($employee->profile_image) {
                Storage::disk('public')->delete($employee->profile_image);
            }
            $employee->profile_image = $request->file('profile_image')->store('employees', 'public');
        }

        $employee->save();

        return redirect()->route('profile.show')->with('success', 'อัปเดตข้อมูลส่วนตัวเรียบร้อย');
    }
}