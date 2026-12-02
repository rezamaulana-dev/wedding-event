<?php

namespace App\Http\Controllers\Admin;

use App\Enums\InvitationStatus;
use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\CheckIn;
use App\Models\Event;
use App\Models\Invitation;
use App\Models\Rsvp;
use App\Services\CheckInStats;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(CheckInStats $checkInStats): View
    {
        $stats = $checkInStats->summary();

        $invitationStats = [
            'total' => Invitation::query()->count(),
            'sent' => Invitation::query()->whereNotNull('sent_at')->count(),
            'pending' => Invitation::query()->whereNull('sent_at')->count(),
            'failed' => Invitation::query()->where('status', InvitationStatus::Failed)->count(),
        ];

        $chart = collect(range(6, 0))->map(function (int $daysAgo): array {
            $date = today()->subDays($daysAgo);

            return [
                'date' => $date->format('Y-m-d'),
                'label' => $date->translatedFormat('d M'),
                'count' => CheckIn::query()->whereDate('checked_in_at', $date)->count(),
            ];
        })->values();

        $recentCheckIns = CheckIn::query()
            ->with(['guest', 'officer'])
            ->latest('checked_in_at')
            ->limit(6)
            ->get();

        $activities = ActivityLog::query()
            ->with('user')
            ->latest('id')
            ->limit(8)
            ->get();

        $latestRsvps = Rsvp::query()
            ->with('guest')
            ->whereNotNull('message')
            ->latest('updated_at')
            ->limit(4)
            ->get();

        $event = Event::current();

        $attendancePercentage = $stats['total_guests'] > 0
            ? round(($stats['attended_guests'] / $stats['total_guests']) * 100, 1)
            : 0;

        return view('admin.dashboard', compact(
            'stats',
            'invitationStats',
            'chart',
            'recentCheckIns',
            'activities',
            'latestRsvps',
            'event',
            'attendancePercentage',
        ));
    }

    public function scan(CheckInStats $checkInStats): View
    {
        $stats = $checkInStats->summary();

        $recentCheckIns = CheckIn::query()
            ->with(['guest', 'officer'])
            ->latest('checked_in_at')
            ->limit(5)
            ->get();

        $event = Event::current();

        return view('admin.scan', compact('stats', 'recentCheckIns', 'event'));
    }
}
