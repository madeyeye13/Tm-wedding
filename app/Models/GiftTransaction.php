<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GiftTransaction extends Model
{
    protected $fillable = ['donor_name', 'donor_email', 'amount', 'currency', 'gateway', 'reference', 'status', 'rsvp_id'];

    protected $casts = [
        'amount' => 'decimal:2',
    ];

    public function rsvp(): BelongsTo
    {
        return $this->belongsTo(Rsvp::class);
    }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'success' => 'bg-green-100 text-green-700',
            'failed' => 'bg-red-100 text-red-700',
            'pending' => 'bg-yellow-100 text-yellow-700',
            default => 'bg-gray-100 text-gray-700',
        };
    }
}