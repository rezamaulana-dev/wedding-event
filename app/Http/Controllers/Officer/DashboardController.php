<?php

namespace App\Http\Controllers\Officer;

use App\Http\Controllers\Controller;
use App\Models\CheckIn;
use App\Models\Event;
use App\Services\CheckInStats;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(CheckInStats $checkInStats): View
    {
        $stats = $checkInStats->summary();

        $myTodayCheckIns = CheckIn::query()
            ->with(['guest', 'officer'])
            ->where('officer_id', auth()->id())
            ->whereDate('checked_in_at', today())
            ->latest('checked_in_at')
            ->limit(6)
            ->get();

        $myTotalCheckIns = CheckIn::query()
            ->where('officer_id', auth()->id())
            ->count();

        $event = Event::current();

        return view('officer.dashboard', compact('stats', 'myTodayCheckIns', 'myTotalCheckIns', 'event'));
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

        return view('officer.scan', compact('stats', 'recentCheckIns', 'event'));
    }
}
