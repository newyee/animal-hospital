<?php

declare(strict_types=1);

namespace App\Enums;

enum TimeSlot: string
{
    case Slot0900 = '09:00';
    case Slot1000 = '10:00';
    case Slot1100 = '11:00';
    case Slot1400 = '14:00';
    case Slot1500 = '15:00';
    case Slot1600 = '16:00';

    /**
     * @return array<int, string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
