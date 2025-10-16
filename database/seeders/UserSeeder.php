<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('123456'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Employee User',
            'email' => 'employee@example.com',
            'password' => Hash::make('123456'),
            'role' => 'employee',
        ]);

        User::create([
            'name' => 'Dean User',
            'email' => 'dean@example.com',
            'password' => Hash::make('123456'),
            'role' => 'dean',
        ]);
    }
}
