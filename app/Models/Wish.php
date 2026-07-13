<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Wish extends Model
{
    protected $fillable = ['name', 'email', 'message', 'admin_reply', 'replied_at', 'is_visible', 'heart_count', 'congrats_count', 'reactions'];

    protected $casts = [
        'is_visible' => 'boolean',
        'replied_at' => 'datetime',
        'reactions' => 'array',
    ];

    public function scopeVisible(Builder $query): Builder
    {
        return $query->where('is_visible', true);
    }
}