<?php

namespace App\Enums;

enum AttendanceStatus: string
{
    case NotAttended = 'not_attended';
    case Attended = 'attended';

    public function label(): string
    {
        return match ($this) {
            self::NotAttended => 'Belum Hadir',
            self::Attended => 'Sudah Hadir',
        };
    }

    public function tone(): string
    {
        return match ($this) {
            self::NotAttended => 'warning',
            self::Attended => 'success',
        };
    }
}
