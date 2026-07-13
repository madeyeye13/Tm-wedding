<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GiftLink extends Model
{
    protected $fillable = ['label', 'url', 'currency_tag', 'description', 'enabled', 'sort_order'];

    protected $casts = [
        'enabled' => 'boolean',
    ];
}