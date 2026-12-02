<?php

namespace App\Http\Controllers\Admin;

use App\Enums\InvitationStatus;
use App\Http\Controllers\Controller;
use App\Models\EmailLog;
use App\Models\Event;
use App\Models\Guest;
use App\Models\Invitation;
use App\Services\ActivityLogger;
use App\Services\InvitationMailer;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InvitationController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::enum(InvitationStatus::class)],
            'delivery' => ['nullable', Rule::in(['sent', 'unsent'])],
        ]);

        $invitations = Invitation::query()
            ->with(['guest', 'checkIn'])
            ->when($filters['q'] ?? null, function (Builder $query, string $term): void {
                $query->whereHas('guest', fn (Builder $guest) => $guest->search($term));
            })
            ->when($filters['status'] ?? null, fn (Builder $query, string $status) => $query->where('status', $status))
            ->when(($filters['delivery'] ?? null) === 'sent', fn (Builder $query) => $query->whereNotNull('sent_at'))
            ->when(($filters['delivery'] ?? null) === 'unsent', fn (Builder $query) => $query->whereNull('sent_at'))
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        $stats = [
            'total' => Invitation::query()->count(),
            'sent' => Invitation::query()->whereNotNull('sent_at')->count(),
            'pending' => Invitation::query()->whereNull('sent_at')->count(),
            'failed' => Invitation::query()->where('status', InvitationStatus::Failed)->count(),
            'cancelled' => Invitation::query()->where('status', InvitationStatus::Cancelled)->count(),
        ];

        $emailStats = [
            'success' => EmailLog::query()->where('status', 'success')->count(),
            'failed' => EmailLog::query()->where('status', 'failed')->count(),
        ];

        return view('admin.invitations.index', compact('invitations', 'filters', 'stats', 'emailStats'));
    }

    public function send(Guest $guest, InvitationMailer $mailer): JsonResponse|RedirectResponse
    {
        $result = $mailer->send($guest->loadMissing('invitation'), Event::current(), request()->user());

        if (request()->expectsJson()) {
            return response()->json([
                'message' => $result['message'],
                'success' => $result['success'],
            ], $result['success'] ? 200 : 422);
        }

        return back()->with($result['success'] ? 'success' : 'error', $result['message']);
    }

    public function bulkSend(Request $request, InvitationMailer $mailer): JsonResponse
    {
        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1', 'max:25'],
            'ids.*' => ['integer', 'exists:guests,id'],
        ]);

        $guests = Guest::query()
            ->with('invitation')
            ->whereIn('id', $validated['ids'])
            ->get();

        $event = Event::current();
        $sent = 0;
        $failed = 0;
        $results = [];

        foreach ($guests as $guest) {
            $result = $mailer->send($guest, $event, $request->user());
            $result['success'] ? $sent++ : $failed++;

            $results[] = [
                'guest_id' => $guest->id,
                'name' => $guest->name,
                'success' => $result['success'],
                'message' => $result['message'],
            ];
        }

        return response()->json([
            'message' => $sent.' undangan terkirim, '.$failed.' gagal.',
            'sent' => $sent,
            'failed' => $failed,
            'results' => $results,
        ]);
    }

    public function cancel(Invitation $invitation, ActivityLogger $activityLogger): JsonResponse|RedirectResponse
    {
        if ($invitation->checkIn()->exists()) {
            $message = 'Undangan tidak dapat dibatalkan karena tamu sudah check-in.';

            return request()->expectsJson()
                ? response()->json(['message' => $message], 422)
                : back()->with('error', $message);
        }

        $invitation->update(['status' => InvitationStatus::Cancelled]);
        $invitation->loadMissing('guest');

        $activityLogger->log(
            'invitation_cancelled',
            'Undangan untuk '.$invitation->guest->name.' dibatalkan.',
            $invitation->guest,
        );

        return request()->expectsJson()
            ? response()->json(['message' => 'Undangan berhasil dibatalkan.'])
            : back()->with('success', 'Undangan berhasil dibatalkan.');
    }

    public function reactivate(Invitation $invitation, ActivityLogger $activityLogger): JsonResponse|RedirectResponse
    {
        $invitation->update([
            'status' => $invitation->sent_at ? InvitationStatus::Sent : InvitationStatus::Pending,
            'expires_at' => null,
        ]);
        $invitation->loadMissing('guest');

        $activityLogger->log(
            'invitation_reactivated',
            'Undangan untuk '.$invitation->guest->name.' diaktifkan kembali.',
            $invitation->guest,
        );

        return request()->expectsJson()
            ? response()->json(['message' => 'Undangan berhasil diaktifkan kembali.'])
            : back()->with('success', 'Undangan berhasil diaktifkan kembali.');
    }

    public function emailLogs(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(['success', 'failed'])],
        ]);

        $logs = EmailLog::query()
            ->with('guest')
            ->when($filters['q'] ?? null, function (Builder $query, string $term): void {
                $query->where(function (Builder $query) use ($term): void {
                    $query->where('email', 'like', "%{$term}%")
                        ->orWhereHas('guest', fn (Builder $guest) => $guest->where('name', 'like', "%{$term}%"));
                });
            })
            ->when($filters['status'] ?? null, fn (Builder $query, string $status) => $query->where('status', $status))
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        $stats = [
            'success' => EmailLog::query()->where('status', 'success')->count(),
            'failed' => EmailLog::query()->where('status', 'failed')->count(),
            'total' => EmailLog::query()->count(),
        ];

        return view('admin.invitations.email-logs', compact('logs', 'filters', 'stats'));
    }
}
