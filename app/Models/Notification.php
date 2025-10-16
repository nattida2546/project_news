<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'message',
        'link',
        'send_on',
        'meta',
    ];

    protected $casts = [
        'meta' => 'array',
        'send_on' => 'date',
    ];
}
