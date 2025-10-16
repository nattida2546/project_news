<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'file_path',
        'original_filename',
        'file_type',
        'file_size',
        'uploaded_by',
        
    ];

    public function uploader()
    {
        return $this->belongsTo(Employee::class, 'uploaded_by');
    }
}
