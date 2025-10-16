<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BannerImage extends Model
{
    protected $fillable = ['banner_id', 'image_path', 'start_date', 'end_date'];

    public function banner()
    {
        return $this->belongsTo(Banner::class);
    }
}
