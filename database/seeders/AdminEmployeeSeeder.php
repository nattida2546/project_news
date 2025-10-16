<?php

namespace Database\Seeders;
use App\Models\Employee;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;


class AdminEmployeeSeeder extends Seeder
{
    public function run(): void
    {
        Employee::create([
            'firstname'  => 'Super',
            'lastname'   => 'Admin',
            'email'      => 'admin@example.com',
            'phone'      => '0800000000',
            'department' => 'ผู้ดูแลระบบ', // ✅ ใช้ department แทน position
            'password'   => Hash::make('123456'),
            'role'       => 'admin',
        ]);
    }
}
