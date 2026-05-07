<?php

namespace App\Enums;

enum BookingStatus: string
{
    case PENDING    = 'pending';
    case CONFIRMED  = 'confirmed';
    case COMPLETED  = 'completed';
    case CANCELLED  = 'cancelled';

    public function label(): string
    {
        return match($this) {
            self::PENDING   => 'Pending',
            self::CONFIRMED => 'Confirmed',
            self::COMPLETED => 'Completed',
            self::CANCELLED => 'Cancelled',
        };
    }

    public function color(): string
    {
        return match($this) {
            self::PENDING   => 'yellow',
            self::CONFIRMED => 'blue',
            self::COMPLETED => 'green',
            self::CANCELLED => 'red',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public static function canTransitionTo(self $current, self $new): bool
    {
        return match($current) {
            self::PENDING   => in_array($new, [self::CONFIRMED, self::CANCELLED]),
            self::CONFIRMED => in_array($new, [self::COMPLETED, self::CANCELLED]),
            self::COMPLETED => false,
            self::CANCELLED => false,
        };
    }
}
