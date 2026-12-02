<?php

namespace App\Http\Controllers\Public;

use App\Enums\RsvpStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Public\RsvpRequest;
use App\Models\Invitation;
use App\Models\Rsvp;
use App\Services\ActivityLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class RsvpController extends Controller
{
    public function store(RsvpRequest $request, string $token, ActivityLogger $activityLogger): JsonResponse|RedirectResponse
    {
        $invitation = Invitation::query()->with('guest')->where('token', $token)->first();

        if (! $invitation) {
            abort(404);
        }

        if (! $invitation->isUsable()) {
            $message = 'Undangan ini sudah tidak aktif sehingga konfirmasi tidak dapat dikirim.';

            return $request->expectsJson()
                ? response()->json(['message' => $message], 410)
                : back()->with('error', $message);
        }

        $guest = $invitation->guest;
        $validated = $request->validated();

        DB::transaction(function () use ($guest, $validated, $activityLogger): void {
            Rsvp::updateOrCreate(
                ['guest_id' => $guest->id],
                [
                    'status' => $validated['status'],
                    'attendee_count' => $validated['attendee_count'],
                    'message' => $validated['message'] ?? null,
                ],
            );

            $guest->update(['rsvp_status' => $validated['status']]);

            $activityLogger->log(
                'rsvp_submitted',
                $guest->name.' mengirim konfirmasi '.($validated['status'] === RsvpStatus::Attending->value ? 'hadir' : 'tidak hadir').'.',
                $guest,
            );
        });

        $rsvp = $guest->fresh('rsvp')->rsvp;

        $message = $validated['status'] === RsvpStatus::Attending->value
            ? 'Terima kasih, konfirmasi kehadiran Anda telah kami simpan.'
            : 'Terima kasih atas konfirmasinya. Kami akan merindukan kehadiran Anda.';

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $message,
                'rsvp' => [
                    'status' => $rsvp->status->value,
                    'status_label' => $rsvp->status->label(),
                    'attendee_count' => $rsvp->attendee_count,
                    'message' => $rsvp->message,
                ],
            ]);
        }

        return back()->with('success', $message);
    }
}
