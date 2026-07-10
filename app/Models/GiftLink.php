<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class GiftLink extends Model
{
    protected $fillable = ['label', 'url', 'enabled', 'sort_order'];

    protected $casts = ['enabled' => 'boolean'];

    public function scopeEnabled(Builder $query): Builder
    {
        return $query->where('enabled', true)->orderBy('sort_order');
    }
}