<?php

namespace App\Enums;

enum RsvpStatus: string
{
    case Pending = 'pending';
    case Attending = 'attending';
    case NotAttending = 'not_attending';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Belum Konfirmasi',
            self::Attending => 'Hadir',
            self::NotAttending => 'Tidak Hadir',
        };
    }

    public function tone(): string
    {
        return match ($this) {
            self::Pending => 'neutral',
            self::Attending => 'success',
            self::NotAttending => 'danger',
        };
    }
}
