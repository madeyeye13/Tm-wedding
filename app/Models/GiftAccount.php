<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class GiftAccount extends Model
{
    protected $fillable = ['label', 'account_name', 'account_number', 'bank_name', 'currency', 'enabled', 'sort_order'];

    protected $casts = ['enabled' => 'boolean'];

    public function scopeEnabled(Builder $query): Builder
    {
        return $query->where('enabled', true)->orderBy('sort_order');
    }
}