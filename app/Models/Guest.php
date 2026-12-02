<?php

namespace App\Models;

use App\Enums\AttendanceStatus;
use App\Enums\InvitationStatus;
use App\Enums\RsvpStatus;
use Database\Factories\GuestFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

#[Fillable([
    'name', 'email', 'phone', 'address', 'guest_count',
    'rsvp_status', 'attendance_status', 'checked_in_at',
])]
class Guest extends Model
{
    /** @use HasFactory<GuestFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'guest_count' => 'integer',
            'rsvp_status' => RsvpStatus::class,
            'attendance_status' => AttendanceStatus::class,
            'checked_in_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::created(function (Guest $guest): void {
            if (! $guest->invitation()->exists()) {
                $guest->invitation()->create([
                    'token' => Str::random(64),
                    'status' => InvitationStatus::Pending->value,
                ]);
            }
        });
    }

    /**
     * @return HasOne<Invitation, $this>
     */
    public function invitation(): HasOne
    {
        return $this->hasOne(Invitation::class);
    }

    /**
     * @return HasOne<CheckIn, $this>
     */
    public function checkIn(): HasOne
    {
        return $this->hasOne(CheckIn::class);
    }

    /**
     * @return HasOne<Rsvp, $this>
     */
    public function rsvp(): HasOne
    {
        return $this->hasOne(Rsvp::class);
    }

    /**
     * @return HasMany<EmailLog, $this>
     */
    public function emailLogs(): HasMany
    {
        return $this->hasMany(EmailLog::class)->latest('id');
    }

    /**
     * @param  Builder<Guest>  $query
     * @return Builder<Guest>
     */
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $term = trim((string) $term);

        if ($term === '') {
            return $query;
        }

        return $query->where(function (Builder $query) use ($term): void {
            $query->where('name', 'like', "%{$term}%")
                ->orWhere('email', 'like', "%{$term}%")
                ->orWhere('phone', 'like', "%{$term}%");
        });
    }

    public function hasCheckedIn(): bool
    {
        return $this->attendance_status === AttendanceStatus::Attended;
    }

    public function invitationUrl(): ?string
    {
        return $this->invitation?->publicUrl();
    }
}
