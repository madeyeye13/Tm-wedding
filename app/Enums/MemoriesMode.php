<?php

namespace App\Enums;

enum MemoriesMode: string
{
    case Off = 'off';
    case On = 'on';
    case AutoOnWeddingDay = 'auto_on_wedding_day';

    public function label(): string
    {
        return match ($this) {
            self::Off => 'Disabled',
            self::On => 'Always On',
            self::AutoOnWeddingDay => 'Auto-enable on Wedding Day',
        };
    }
}