<?php

namespace App\Services;

use App\Enums\InvitationStatus;
use App\Mail\InvitationMail;
use App\Models\EmailLog;
use App\Models\Event;
use App\Models\Guest;
use App\Models\Invitation;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Throwable;

class InvitationMailer
{
    public function __construct(private readonly ActivityLogger $activityLogger) {}

    /**
     * @return array{success: bool, message: string}
     */
    public function send(Guest $guest, Event $event, ?User $actor = null): array
    {
        $invitation = $guest->invitation;

        if (! $invitation) {
            return ['success' => false, 'message' => 'Undangan untuk tamu ini belum tersedia.'];
        }

        if ($invitation->isCancelled()) {
            return ['success' => false, 'message' => 'Undangan sudah dibatalkan sehingga tidak dapat dikirim.'];
        }

        if (blank($guest->email)) {
            $this->recordFailure($guest, $invitation, 'Undangan Pernikahan', 'Alamat email tamu belum diisi.');

            return ['success' => false, 'message' => 'Tamu belum memiliki alamat email.'];
        }

        $subject = 'Undangan Pernikahan '.$event->coupleNames();

        try {
            Mail::to($guest->email, $guest->name)->send(new InvitationMail($guest, $event, $invitation));

            $invitation->update([
                'status' => InvitationStatus::Sent,
                'sent_at' => now(),
            ]);

            EmailLog::create([
                'guest_id' => $guest->getKey(),
                'email' => $guest->email,
                'subject' => $subject,
                'status' => 'success',
                'sent_at' => now(),
            ]);

            $this->activityLogger->log(
                'invitation_sent',
                'Undangan dikirim ke '.$guest->name.' ('.$guest->email.').',
                $guest,
                $actor,
            );

            return ['success' => true, 'message' => 'Undangan berhasil dikirim ke '.$guest->email.'.'];
        } catch (Throwable $exception) {
            report($exception);

            $this->recordFailure($guest, $invitation, $subject, $exception->getMessage(), $actor);

            return ['success' => false, 'message' => 'Undangan gagal dikirim: '.Str::limit($exception->getMessage(), 160)];
        }
    }

    private function recordFailure(Guest $guest, Invitation $invitation, string $subject, string $error, ?User $actor = null): void
    {
        $invitation->update(['status' => InvitationStatus::Failed]);

        EmailLog::create([
            'guest_id' => $guest->getKey(),
            'email' => $guest->email ?: '-',
            'subject' => $subject,
            'status' => 'failed',
            'error_message' => Str::limit($error, 1000),
        ]);

        $this->activityLogger->log(
            'invitation_failed',
            'Pengiriman undangan ke '.$guest->name.' gagal.',
            $guest,
            $actor,
        );
    }
}
