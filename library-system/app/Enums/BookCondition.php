<?php

namespace App\Enums;

enum BookCondition: string
{
    case GOOD = 'good';
    case FAIR = 'fair';
    case DAMAGED = 'damaged';
    case LOST = 'lost';

    public function label(): string
    {
        return match ($this) {
            self::GOOD => 'Baik',
            self::FAIR => 'Cukup',
            self::DAMAGED => 'Rusak',
            self::LOST => 'Hilang',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::GOOD => 'green',
            self::FAIR => 'yellow',
            self::DAMAGED => 'orange',
            self::LOST => 'red',
        };
    }
}
