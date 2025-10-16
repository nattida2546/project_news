<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('scheduled_emails', function (Blueprint $table) {
            $table->id();
            
            // ✅ เชื่อมโยงกับข่าว
            $table->foreignId('news_id')->constrained('news')->onDelete('cascade');

            // ✅ หัวเรื่องอีเมล
            $table->string('subject');

            // ✅ เนื้อหาข้อความในอีเมล
            $table->text('content');

            // ✅ วันที่จะส่งอีเมล (ใช้สำหรับตั้งเวลา)
            $table->date('send_at');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('scheduled_emails');
    }
};
