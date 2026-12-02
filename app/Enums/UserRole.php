<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case Officer = 'officer';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Administrator',
            self::Officer => 'Petugas',
        };
    }
}
