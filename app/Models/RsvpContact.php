<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RsvpContact extends Model
{
    protected $fillable = ['name', 'phone', 'sort_order'];
}