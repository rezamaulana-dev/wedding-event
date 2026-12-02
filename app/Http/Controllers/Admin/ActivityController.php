<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ActivityController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'action' => ['nullable', 'string', Rule::in([
                'login', 'guest_created', 'guest_updated', 'guest_deleted',
                'guest_checked_in', 'invitation_sent', 'invitation_failed',
                'invitation_cancelled', 'invitation_reactivated', 'rsvp_submitted',
                'officer_created', 'officer_updated', 'officer_deleted',
                'event_updated', 'password_changed',
            ])],
        ]);

        $logs = ActivityLog::query()
            ->with('user')
            ->when($filters['action'] ?? null, fn ($query, $action) => $query->where('action', $action))
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        $actions = ActivityLog::query()
            ->select('action')
            ->distinct()
            ->orderBy('action')
            ->pluck('action');

        return view('admin.activity.index', compact('logs', 'filters', 'actions'));
    }
}
