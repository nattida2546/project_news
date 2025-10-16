<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Student;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        Student::insert([
            [
                'firstname' => 'นัทธิดา',
                'lastname' => 'เพ็งน้ำคำ',
                'email' => 'nattida@example.com',
                'major' => 'วิศวกรรมคอมพิวเตอร์',
                'year' => '4',
                'is_active' => true,
            ],
            [
                'firstname' => 'สมชาย',
                'lastname' => 'ใจดี',
                'email' => 'somchai@example.com',
                'major' => 'เทคโนโลยีสารสนเทศ',
                'year' => '3',
                'is_active' => true,
            ],
            [
                'firstname' => 'อารีย์',
                'lastname' => 'พูนสุข',
                'email' => 'aree@example.com',
                'major' => 'วิทยาการคอมพิวเตอร์',
                'year' => '2',
                'is_active' => false, // คนนี้จะไม่ได้รับเมล
            ],
        ]);
    }
}
