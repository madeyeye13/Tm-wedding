<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Memory extends Model
{
    protected $fillable = ['guest_name', 'type', 'path', 'thumbnail_path', 'caption', 'approved'];

    protected $casts = ['approved' => 'boolean'];

    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('approved', true);
    }

    public function isVideo(): bool
    {
        return $this->type === 'video';
    }
}