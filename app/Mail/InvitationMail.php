<?php

namespace App\Mail;

use App\Models\Event;
use App\Models\Guest;
use App\Models\Invitation;
use App\Services\QrCodeService;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class InvitationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public readonly Guest $guest,
        public readonly Event $event,
        public readonly Invitation $invitation,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Undangan Pernikahan '.$this->event->coupleNames(),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'mail.invitation',
            with: [
                'guest' => $this->guest,
                'event' => $this->event,
                'invitation' => $this->invitation,
                'qrPng' => app(QrCodeService::class)->pngBinary($this->invitation),
            ],
        );
    }
}
