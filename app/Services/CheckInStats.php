<?php

namespace App\Services;

use App\Enums\AttendanceStatus;
use App\Models\CheckIn;
use App\Models\Guest;
use App\Models\Rsvp;

class CheckInStats
{
    /**
     * @return array<string, int>
     */
    public function summary(): array
    {
        $totalGuests = Guest::query()->count();
        $attendedGuests = Guest::query()->where('attendance_status', AttendanceStatus::Attended)->count();

        return [
            'total_guests' => $totalGuests,
            'attended_guests' => $attendedGuests,
            'not_attended_guests' => max(0, $totalGuests - $attendedGuests),
            'invited_persons' => (int) Guest::query()->sum('guest_count'),
            'attended_persons' => (int) Guest::query()->where('attendance_status', AttendanceStatus::Attended)->sum('guest_count'),
            'today_check_ins' => CheckIn::query()->whereDate('checked_in_at', today())->count(),
            'rsvp_attending' => Rsvp::query()->where('status', 'attending')->count(),
            'rsvp_not_attending' => Rsvp::query()->where('status', 'not_attending')->count(),
        ];
    }
}
