<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Rsvp extends Model
{
    protected $fillable = [
        'full_name',
        'email',
        'phone',
        'relationship',
        'attending',
        'additional_guests',
        'additional_guest_names',
        'message',
        'edit_token',
        'qr_token',
        'checked_in_at',
        'checked_in_by',
    ];

    protected $casts = [
        'attending' => 'boolean',
        'additional_guest_names' => 'array',
        'checked_in_at' => 'datetime',
    ];

    /**
     * Generate a unique edit token
     */
    public static function generateEditToken(): string
    {
        do {
            $token = bin2hex(random_bytes(32));
        } while (self::where('edit_token', $token)->exists());

        return $token;
    }

    /**
     * Generate a unique QR token (only for attending guests)
     */
    public static function generateQrToken(): string
    {
        do {
            $token = bin2hex(random_bytes(32));
        } while (self::where('qr_token', $token)->exists());

        return $token;
    }

    /**
     * Find RSVP by edit token
     */
    public static function findByEditToken(string $token): ?self
    {
        return self::where('edit_token', $token)->first();
    }

    /**
     * Find RSVP by QR token
     */
    public static function findByQrToken(string $token): ?self
    {
        return self::where('qr_token', $token)->first();
    }

    /**
     * Checked in by staff member
     */
    public function checkedInBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'checked_in_by');
    }

    /**
     * Get total party size
     */
    public function getTotalPartySize(): int
    {
        if (!$this->attending) {
            return 0;
        }
        return 1 + ($this->additional_guests ?? 0);
    }

    /**
     * Get formatted guest list (primary + additional)
     */
    public function getGuestList(): array
    {
        $guests = [$this->full_name];
        
        if ($this->additional_guest_names && is_array($this->additional_guest_names)) {
            $guests = array_merge($guests, $this->additional_guest_names);
        }

        return $guests;
    }

    /**
     * Is checked in?
     */
    public function isCheckedIn(): bool
    {
        return $this->checked_in_at !== null;
    }
}