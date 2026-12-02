<?php

namespace App\Enums;

enum InvitationStatus: string
{
    case Pending = 'pending';
    case Sent = 'sent';
    case Failed = 'failed';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Belum Terkirim',
            self::Sent => 'Terkirim',
            self::Failed => 'Gagal Terkirim',
            self::Cancelled => 'Dibatalkan',
        };
    }

    public function tone(): string
    {
        return match ($this) {
            self::Pending => 'neutral',
            self::Sent => 'success',
            self::Failed => 'danger',
            self::Cancelled => 'warning',
        };
    }
}
