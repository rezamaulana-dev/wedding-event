<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Invitation;
use App\Services\QrCodeService;
use Illuminate\Http\Response;
use Illuminate\Support\Str;
use Illuminate\View\View;

class InvitationController extends Controller
{
    public function general(): View
    {
        $event = Event::current()->load('photos');

        return view('invitation.show', [
            'event' => $event,
            'invitation' => null,
            'guest' => null,
            'isPersonal' => false,
        ]);
    }

    public function show(string $token): View|Response
    {
        $invitation = Invitation::query()
            ->with(['guest.rsvp', 'guest.checkIn.officer'])
            ->where('token', $token)
            ->first();

        abort_if(! $invitation, 404);

        $event = Event::current()->load('photos');

        if (! $invitation->isUsable()) {
            return response()->view('invitation.inactive', [
                'event' => $event,
                'invitation' => $invitation,
            ], 410);
        }

        return response()
            ->view('invitation.show', [
                'event' => $event,
                'invitation' => $invitation,
                'guest' => $invitation->guest,
                'isPersonal' => true,
            ])
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate');
    }

    public function qrCode(string $token, QrCodeService $qrCodeService): Response
    {
        $invitation = $this->usableInvitation($token);
        $svg = $qrCodeService->renderSvg($invitation);

        if ($svg !== null) {
            return response($svg, 200, [
                'Content-Type' => 'image/svg+xml',
                'Cache-Control' => 'no-store, no-cache, must-revalidate',
            ]);
        }

        $png = $qrCodeService->pngBinary($invitation);

        abort_if($png === null, 500, 'QR Code tidak dapat dibuat.');

        return response($png, 200, [
            'Content-Type' => 'image/png',
            'Cache-Control' => 'no-store',
        ]);
    }

    public function downloadQr(string $token, QrCodeService $qrCodeService): Response
    {
        $invitation = $this->usableInvitation($token);
        $png = $qrCodeService->pngBinary($invitation);

        abort_if($png === null, 500, 'QR Code tidak dapat dibuat.');

        return response($png, 200, [
            'Content-Type' => 'image/png',
            'Content-Disposition' => 'attachment; filename="QR-'.Str::slug($invitation->guest->name).'.png"',
            'Cache-Control' => 'no-store',
        ]);
    }

    private function usableInvitation(string $token): Invitation
    {
        $invitation = Invitation::query()
            ->with('guest')
            ->where('token', $token)
            ->first();

        abort_if(! $invitation, 404);
        abort_unless($invitation->isUsable(), 410, 'Undangan tidak aktif.');

        return $invitation;
    }
}
