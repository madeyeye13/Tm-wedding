<?php

namespace App\Models;

use App\Enums\MemoriesMode;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $fillable = [
        'groom_full_name', 'bride_full_name', 'hashtag', 'couple_email', 'love_story',
        'bride_family_line', 'groom_family_line',
        'wedding_date', 'wedding_time', 'wedding_venue', 'reception_venue', 'wedding_address_full',
        'color_theme_label',
        'heading_font', 'body_font', 'palette',
        'logo_path', 'story_photo_path', 'hero_gallery_image_id',
        'rsvp_deadline', 'max_guests_per_rsvp',
        'gallery_locked', 'gallery_password',
        'memories_mode',
        'checkin_password',
        'gift_bank_transfer_enabled', 'gift_paystack_enabled', 'gift_flutterwave_enabled', 'gift_links_enabled',
    ];

    protected $casts = [
        'wedding_date' => 'date',
        'wedding_time' => 'datetime:H:i',
        'palette' => 'array',
        'rsvp_deadline' => 'datetime',
        'gallery_locked' => 'boolean',
        'gift_bank_transfer_enabled' => 'boolean',
        'gift_paystack_enabled' => 'boolean',
        'gift_flutterwave_enabled' => 'boolean',
        'gift_links_enabled' => 'boolean',
        'memories_mode' => MemoriesMode::class,
    ];

    /**
     * Single-row settings, cached. Call Setting::current() anywhere
     * instead of Setting::first() so we don't hit the DB on every request.
     */
    public static function current(): self
    {
        return Cache::rememberForever('site.settings', fn () => self::firstOrFail());
    }

    public static function flushCache(): void
    {
        Cache::forget('site.settings');
    }

    protected static function booted(): void
    {
        static::saved(fn () => self::flushCache());
        static::deleted(fn () => self::flushCache());
    }

    public function heroImage()
    {
        return $this->belongsTo(GalleryImage::class, 'hero_gallery_image_id');
    }

    public function chapters()
    {
        return $this->hasMany(Chapter::class)->orderBy('sort_order');
    }

    public function isRsvpOpen(): bool
    {
        return $this->rsvp_deadline === null || now()->lt($this->rsvp_deadline);
    }

    public function isMemoriesPageVisible(): bool
    {
        return match ($this->memories_mode) {
            MemoriesMode::On => true,
            MemoriesMode::Off => false,
            MemoriesMode::AutoOnWeddingDay => now()->isSameDay($this->wedding_date),
        };
    }
}