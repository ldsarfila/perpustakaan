<?php

namespace App\Enums;

enum UserRole: string
{
    case SUPER_ADMIN = 'super_admin';
    case ADMIN = 'admin';
    case OFFICER = 'officer';
    case MEMBER = 'member';

    public function label(): string
    {
        return match ($this) {
            self::SUPER_ADMIN => 'Super Admin',
            self::ADMIN => 'Admin Perpustakaan',
            self::OFFICER => 'Petugas',
            self::MEMBER => 'Anggota',
        };
    }

    public static function values(): array
    {
        return [
            self::SUPER_ADMIN->value,
            self::ADMIN->value,
            self::OFFICER->value,
            self::MEMBER->value,
        ];
    }
}
