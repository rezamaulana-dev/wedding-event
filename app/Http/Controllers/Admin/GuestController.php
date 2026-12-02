<?php

namespace App\Http\Controllers\Admin;

use App\Enums\AttendanceStatus;
use App\Enums\InvitationStatus;
use App\Enums\RsvpStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\GuestRequest;
use App\Models\Event;
use App\Models\Guest;
use App\Models\Invitation;
use App\Services\ActivityLogger;
use App\Services\InvitationMailer;
use App\Services\QrCodeService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class GuestController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'invitation_status' => ['nullable', Rule::in(['pending', 'sent', 'failed', 'cancelled'])],
            'attendance' => ['nullable', Rule::in(['attended', 'not_attended'])],
            'rsvp' => ['nullable', Rule::enum(RsvpStatus::class)],
            'sort' => ['nullable', Rule::in(['latest', 'name', 'checked_in'])],
        ]);

        $guests = $this->filteredQuery($filters)
            ->paginate(10)
            ->withQueryString();

        $summary = $this->summary();

        if ($request->expectsJson()) {
            return response()->json([
                'html' => view('admin.guests._results', ['guests' => $guests])->render(),
                'total' => $guests->total(),
                'summary' => $summary,
            ]);
        }

        return view('admin.guests.index', compact('guests', 'filters', 'summary'));
    }

    public function store(GuestRequest $request, ActivityLogger $activityLogger): JsonResponse|RedirectResponse
    {
        $guest = Guest::create($request->validated());

        $activityLogger->log(
            'guest_created',
            'Tamu baru '.$guest->name.' ditambahkan.',
            $guest,
        );

        $guest->load('invitation');

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Tamu berhasil ditambahkan. QR code unik otomatis dibuat.',
                'guest' => $guest,
            ], 201);
        }

        return redirect()->route('admin.guests.index')->with('success', 'Tamu berhasil ditambahkan.');
    }

    public function show(Guest $guest): JsonResponse
    {
        $guest->load(['invitation', 'checkIn.officer', 'rsvp', 'emailLogs']);

        return response()->json([
            'html' => view('admin.guests._detail', ['guest' => $guest])->render(),
        ]);
    }

    public function update(GuestRequest $request, Guest $guest, ActivityLogger $activityLogger): JsonResponse|RedirectResponse
    {
        $guest->update($request->validated());

        $activityLogger->log(
            'guest_updated',
            'Data tamu '.$guest->name.' diperbarui.',
            $guest,
        );

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Data tamu berhasil diperbarui.']);
        }

        return redirect()->route('admin.guests.index')->with('success', 'Data tamu berhasil diperbarui.');
    }

    public function destroy(Guest $guest, ActivityLogger $activityLogger): JsonResponse|RedirectResponse
    {
        $name = $guest->name;

        DB::transaction(function () use ($guest): void {
            $this->deleteQrFile($guest);
            $guest->delete();
        });

        $activityLogger->log('guest_deleted', 'Tamu '.$name.' dihapus dari daftar.');

        if (request()->expectsJson()) {
            return response()->json(['message' => 'Tamu '.$name.' berhasil dihapus.']);
        }

        return redirect()->route('admin.guests.index')->with('success', 'Tamu berhasil dihapus.');
    }

    public function bulk(Request $request, InvitationMailer $mailer, ActivityLogger $activityLogger): JsonResponse
    {
        $validated = $request->validate([
            'action' => ['required', Rule::in(['delete', 'send'])],
            'ids' => ['required', 'array', 'min:1', 'max:50'],
            'ids.*' => ['integer', 'exists:guests,id'],
        ]);

        $guests = Guest::query()
            ->with('invitation')
            ->whereIn('id', $validated['ids'])
            ->get();

        if ($validated['action'] === 'delete') {
            $count = $guests->count();

            DB::transaction(function () use ($guests): void {
                foreach ($guests as $guest) {
                    $this->deleteQrFile($guest);
                }

                Guest::query()->whereIn('id', $guests->pluck('id'))->delete();
            });

            $activityLogger->log('guest_deleted', $count.' tamu dihapus melalui aksi massal.');

            return response()->json(['message' => $count.' tamu berhasil dihapus.']);
        }

        $event = Event::current();
        $sent = 0;
        $failed = 0;
        $results = [];

        foreach ($guests as $guest) {
            $result = $mailer->send($guest, $event, $request->user());
            $result['success'] ? $sent++ : $failed++;
            $results[] = ['guest_id' => $guest->id, 'name' => $guest->name, 'success' => $result['success'], 'message' => $result['message']];
        }

        return response()->json([
            'message' => $sent.' undangan berhasil dikirim, '.$failed.' gagal.',
            'sent' => $sent,
            'failed' => $failed,
            'results' => $results,
        ]);
    }

    public function qrCode(Guest $guest, QrCodeService $qrCodeService): Response
    {
        $invitation = $this->ensureInvitation($guest);
        $svg = $qrCodeService->renderSvg($invitation);

        if ($svg !== null) {
            return response($svg, 200, [
                'Content-Type' => 'image/svg+xml',
                'Cache-Control' => 'no-store',
            ]);
        }

        $png = $qrCodeService->pngBinary($invitation);
        abort_if($png === null, 500, 'QR Code tidak dapat dibuat.');

        return response($png, 200, ['Content-Type' => 'image/png', 'Cache-Control' => 'no-store']);
    }

    public function downloadQr(Guest $guest, QrCodeService $qrCodeService): Response
    {
        $invitation = $this->ensureInvitation($guest);
        $png = $qrCodeService->pngBinary($invitation);

        abort_if($png === null, 500, 'QR Code tidak dapat dibuat.');

        return response($png, 200, [
            'Content-Type' => 'image/png',
            'Content-Disposition' => 'attachment; filename="QR-'.Str::slug($guest->name).'.png"',
            'Cache-Control' => 'no-store',
        ]);
    }

    public function regenerateQr(Guest $guest, ActivityLogger $activityLogger): JsonResponse|RedirectResponse
    {
        $invitation = $this->ensureInvitation($guest);
        $invitation->regenerateQr();

        $activityLogger->log('guest_updated', 'QR code untuk '.$guest->name.' dibuat ulang.', $guest);

        if (request()->expectsJson()) {
            return response()->json(['message' => 'QR code berhasil dibuat ulang.']);
        }

        return back()->with('success', 'QR code berhasil dibuat ulang.');
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return Builder<Guest>
     */
    private function filteredQuery(array $filters): Builder
    {
        return Guest::query()
            ->with(['invitation', 'checkIn.officer'])
            ->search($filters['q'] ?? null)
            ->when($filters['invitation_status'] ?? null, function (Builder $query, string $status): void {
                $query->whereHas('invitation', fn (Builder $invitation) => $invitation->where('status', $status));
            })
            ->when($filters['attendance'] ?? null, function (Builder $query, string $attendance): void {
                $query->where('attendance_status', $attendance);
            })
            ->when($filters['rsvp'] ?? null, function (Builder $query, string $rsvp): void {
                $query->where('rsvp_status', $rsvp);
            })
            ->when(($filters['sort'] ?? 'latest') === 'name', fn (Builder $query) => $query->orderBy('name'))
            ->when(($filters['sort'] ?? 'latest') === 'checked_in', fn (Builder $query) => $query->orderByDesc('checked_in_at'))
            ->when(($filters['sort'] ?? 'latest') === 'latest', fn (Builder $query) => $query->latest());
    }

    /**
     * @return array<string, int>
     */
    private function summary(): array
    {
        return [
            'total' => Guest::query()->count(),
            'attended' => Guest::query()->where('attendance_status', AttendanceStatus::Attended)->count(),
            'not_attended' => Guest::query()->where('attendance_status', AttendanceStatus::NotAttended)->count(),
            'rsvp_attending' => Guest::query()->where('rsvp_status', RsvpStatus::Attending)->count(),
            'sent' => Guest::query()->whereHas('invitation', fn (Builder $query) => $query->where('status', InvitationStatus::Sent))->count(),
        ];
    }

    private function ensureInvitation(Guest $guest): Invitation
    {
        return $guest->invitation ?? $guest->invitation()->create([
            'token' => Str::random(64),
            'status' => InvitationStatus::Pending->value,
        ]);
    }

    private function deleteQrFile(Guest $guest): void
    {
        $path = $guest->invitation?->qr_code_path;

        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
