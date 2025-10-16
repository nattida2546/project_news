<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RequestForm extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'email',      // 📌 เพิ่มฟิลด์นี้
        'status',
        'user_id',
        'request_date',
    ];

    protected $casts = [
        'request_date' => 'date',
    ];
}
