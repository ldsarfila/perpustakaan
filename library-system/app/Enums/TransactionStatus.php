<?php

namespace App\Enums;

enum TransactionStatus: string
{
    case BORROWED = 'borrowed';
    case RETURNED = 'returned';
    case OVERDUE = 'overdue';
    case PENDING = 'pending';

    public function label(): string
    {
        return match ($this) {
            self::BORROWED => 'Dipinjam',
            self::RETURNED => 'Dikembalikan',
            self::OVERDUE => 'Terlambat',
            self::PENDING => 'Menunggu',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::BORROWED => 'blue',
            self::RETURNED => 'green',
            self::OVERDUE => 'red',
            self::PENDING => 'yellow',
        };
    }
}
