<?php

namespace App\Models;

use Database\Factories\EventFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

#[Fillable([
    'groom_name', 'groom_nickname', 'bride_name', 'bride_nickname',
    'groom_photo', 'bride_photo', 'main_photo',
    'groom_parents', 'bride_parents',
    'event_date', 'akad_time', 'reception_time',
    'venue', 'address', 'maps_url', 'description',
    'bank_name', 'bank_account_number', 'bank_account_name', 'gift_note',
])]
class Event extends Model
{
    /** @use HasFactory<EventFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'event_date' => 'date',
        ];
    }

    public static function current(): self
    {
        return self::query()->oldest('id')->first() ?? new self([
            'groom_name' => 'Mempelai Pria',
            'bride_name' => 'Mempelai Wanita',
            'event_date' => now()->addMonths(3),
        ]);
    }

    /**
     * @return HasMany<EventPhoto, $this>
     */
    public function photos(): HasMany
    {
        return $this->hasMany(EventPhoto::class)->orderBy('sort_order')->orderBy('id');
    }

    public function coupleNames(): string
    {
        return $this->groom_name.' & '.$this->bride_name;
    }

    public function groomDisplayName(): string
    {
        return $this->groom_nickname ?: $this->groom_name;
    }

    public function brideDisplayName(): string
    {
        return $this->bride_nickname ?: $this->bride_name;
    }

    public function eventDateLabel(): string
    {
        return $this->event_date?->translatedFormat('l, d F Y') ?? '-';
    }

    public function eventDateShort(): string
    {
        return $this->event_date?->translatedFormat('d . m . Y') ?? '-';
    }

    public function timeLabel(?string $time): ?string
    {
        if (! $time) {
            return null;
        }

        return Carbon::parse($time)->format('H:i');
    }

    public function akadTimeLabel(): ?string
    {
        return $this->timeLabel($this->akad_time);
    }

    public function receptionTimeLabel(): ?string
    {
        return $this->timeLabel($this->reception_time);
    }

    public function countdownTargetIso(): string
    {
        $date = $this->event_date?->format('Y-m-d') ?? now()->addMonths(3)->format('Y-m-d');
        $time = $this->akad_time ?: ($this->reception_time ?: '09:00:00');

        return Carbon::parse($date.' '.$time)->toIso8601String();
    }

    public function mapsLink(): string
    {
        if (filled($this->maps_url)) {
            return $this->maps_url;
        }

        return 'https://www.google.com/maps/search/?api=1&query='.urlencode(trim(($this->venue ?? '').' '.($this->address ?? '')));
    }

    public function hasGiftInformation(): bool
    {
        return filled($this->bank_name) && filled($this->bank_account_number);
    }
}
