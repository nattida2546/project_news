<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ScheduledEmail extends Model
{
    use HasFactory;

    protected $fillable = [
        'news_id',
        'subject',
        'content',
        'send_at',
    ];

    public function news()
    {
        return $this->belongsTo(News::class);
    }
}
