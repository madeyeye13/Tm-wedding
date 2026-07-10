<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GiftTransaction extends Model
{
    protected $fillable = [
        'donor_name', 'donor_email', 'amount', 'currency', 'gateway', 'reference', 'status', 'rsvp_id',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
    ];

    public function rsvp()
    {
        return $this->belongsTo(Rsvp::class);
    }

    public function isSuccessful(): bool
    {
        return $this->status === 'success';
    }
}