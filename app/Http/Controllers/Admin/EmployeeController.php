<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class EmployeeController extends Controller
{
    public function index(Request $request)
{
    $query = \App\Models\Employee::query();

    // 🔎 ค้นหาจากชื่อ-นามสกุล
    if ($request->filled('name')) {
        $query->where(function($q) use ($request) {
            $q->where('firstname', 'like', '%' . $request->name . '%')
              ->orWhere('lastname', 'like', '%' . $request->name . '%');
        });
    }

    // 🔎 ค้นหาจากแผนก
    if ($request->filled('department')) {
        $query->where('department', 'like', '%' . $request->department . '%');
    }

    // ✅ ดึงข้อมูลพร้อมแบ่งหน้า
    $employees = $query->orderBy('id', 'desc')->paginate(10);
    $employees->appends($request->all()); // เก็บค่าค้นหาใน pagination

    return view('admin.employees.index', compact('employees'));
}

    public function create()
    {
        return view('admin.employees.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'firstname'     => 'required|string|max:100',
            'lastname'      => 'required|string|max:100',
            'email'         => 'required|email|unique:employees,email',
            'password'      => 'required|min:6|confirmed',
            'role'          => 'required|in:admin,employee,dean',
            'phone'         => 'nullable|string|max:20',
            'department'    => 'nullable|string|max:100',
            'profile_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $path = null;
        if ($request->hasFile('profile_image')) {
            // เก็บไฟล์ไปที่ storage/app/public/employees
            $path = $request->file('profile_image')->store('employees', 'public');
        }

        Employee::create([
            'firstname'     => $request->firstname,
            'lastname'      => $request->lastname,
            'email'         => $request->email,
            'phone'         => $request->phone,
            'department'    => $request->department,
            'password'      => Hash::make($request->password),
            'role'          => $request->role,
            'profile_image' => $path,
        ]);

        return redirect()->route('admin.employees.index')->with('success', 'เพิ่มพนักงานเรียบร้อย');
    }

    public function edit($id)
    {
        $employee = Employee::findOrFail($id);
        return view('admin.employees.edit', compact('employee'));
    }

    public function update(Request $request, $id)
    {
        $employee = Employee::findOrFail($id);

        $request->validate([
            'firstname'     => 'required|string|max:100',
            'lastname'      => 'required|string|max:100',
            'email'         => 'required|email|unique:employees,email,' . $employee->id,
            'role'          => 'required|in:admin,employee,dean',
            'phone'         => 'nullable|string|max:20',
            'department'    => 'nullable|string|max:100',
            'password'      => 'nullable|min:6|confirmed',
            'profile_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('profile_image')) {
            // ลบรูปเก่าออกก่อน
            if ($employee->profile_image && file_exists(storage_path('app/public/' . $employee->profile_image))) {
                unlink(storage_path('app/public/' . $employee->profile_image));
            }
            // อัปโหลดใหม่
            $employee->profile_image = $request->file('profile_image')->store('employees', 'public');
        }

        if ($request->filled('password')) {
            $employee->password = Hash::make($request->password);
        }

        $employee->firstname  = $request->firstname;
        $employee->lastname   = $request->lastname;
        $employee->email      = $request->email;
        $employee->phone      = $request->phone;
        $employee->department = $request->department;
        $employee->role       = $request->role;

        $employee->save();

        return redirect()->route('admin.employees.index')->with('success', 'อัปเดตข้อมูลพนักงานเรียบร้อย');
    }

    public function destroy($id)
    {
        $employee = Employee::findOrFail($id);

        // ลบรูปออกจาก storage ถ้ามี
        if ($employee->profile_image && file_exists(storage_path('app/public/' . $employee->profile_image))) {
            unlink(storage_path('app/public/' . $employee->profile_image));
        }

        $employee->delete();

        return redirect()->route('admin.employees.index')->with('success', 'ลบพนักงานเรียบร้อยแล้ว');
    }
}
