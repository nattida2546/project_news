<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'content',
        'category',
        'subcategory',
        'employee_id',
        'image',
        'document_path',
        'activity_images',
    ];

    protected $casts = [
        'activity_images' => 'array',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
