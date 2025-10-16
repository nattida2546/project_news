<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('request_forms', function (Blueprint $table) {
            $table->id();
            $table->string('title'); 
            $table->text('description')->nullable(); 
            $table->string('email'); 
            $table->string('status')->default('pending'); 
            $table->unsignedBigInteger('user_id')->nullable(); 
            $table->date('request_date')->default(now()); 
            $table->timestamps(); 
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('request_forms');
    }
};
