<?php

namespace App\Enums;

enum GuestRelationship: string
{
    case Family = 'family';
    case GroomFriend = 'groom_friend';
    case BrideFriend = 'bride_friend';
    case Both = 'both';

    public function label(): string
    {
        return match ($this) {
            self::Family => 'Family',
            self::GroomFriend => "Groom's Friend",
            self::BrideFriend => "Bride's Friend",
            self::Both => "Friend of Both",
        };
    }

    public static function options(): array
    {
        return array_map(
            fn (self $case) => ['value' => $case->value, 'label' => $case->label()],
            self::cases()
        );
    }
}