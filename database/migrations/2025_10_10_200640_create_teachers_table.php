<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('teachers', function (Blueprint $table) {
            $table->id();
            $table->string('firstname');
            $table->string('lastname');
            $table->string('email')->unique();
            $table->string('phone')->nullable();
            $table->string('department')->nullable(); // เช่น ฝ่ายวิชาการ, งานวิจัย ฯลฯ
            $table->string('major')->nullable();      // เช่น วิศวกรรมคอมพิวเตอร์
            $table->string('position')->nullable();   // เช่น อาจารย์, หัวหน้าภาค ฯลฯ
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('teachers');
    }
};
