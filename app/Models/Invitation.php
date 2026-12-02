<?php

namespace App\Models;

use App\Enums\InvitationStatus;
use App\Services\QrCodeService;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Storage;

#[Fillable(['guest_id', 'token', 'qr_code_path', 'sent_at', 'status', 'expires_at'])]
class Invitation extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => InvitationStatus::class,
            'sent_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::created(function (Invitation $invitation): void {
            app(QrCodeService::class)->generate($invitation);
        });
    }

    /**
     * @return BelongsTo<Guest, $this>
     */
    public function guest(): BelongsTo
    {
        return $this->belongsTo(Guest::class);
    }

    /**
     * @return HasOne<CheckIn, $this>
     */
    public function checkIn(): HasOne
    {
        return $this->hasOne(CheckIn::class);
    }

    public function isCancelled(): bool
    {
        return $this->status === InvitationStatus::Cancelled;
    }

    public function isExpired(): bool
    {
        return $this->expires_at !== null && $this->expires_at->isPast();
    }

    public function isUsable(): bool
    {
        return ! $this->isCancelled() && ! $this->isExpired();
    }

    public function publicUrl(): string
    {
        return route('invitation.show', $this->token);
    }

    public function qrCodeUrl(): ?string
    {
        if (blank($this->qr_code_path)) {
            return null;
        }

        return Storage::disk('public')->url($this->qr_code_path);
    }

    public function qrPng(): ?string
    {
        if (blank($this->qr_code_path) || ! Storage::disk('public')->exists($this->qr_code_path)) {
            return null;
        }

        return Storage::disk('public')->get($this->qr_code_path);
    }

    public function regenerateQr(): void
    {
        $path = app(QrCodeService::class)->generate($this, force: true);

        if ($path) {
            $this->forceFill(['qr_code_path' => $path])->saveQuietly();
        }
    }
}
