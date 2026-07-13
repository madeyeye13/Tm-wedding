<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Chapter extends Model
{
    protected $fillable = ['setting_id', 'title', 'content', 'sort_order', 'published'];

    public function setting()
    {
        return $this->belongsTo(Setting::class);
    }
}