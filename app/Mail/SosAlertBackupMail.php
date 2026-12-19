<?php

namespace App\Mail;

use App\Models\SosAlert;
use App\Models\TrustedContact;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SosAlertBackupMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public SosAlert $alert,
        public TrustedContact $contact,
        public string $ackUrl,
    ) {
    }

    public function envelope(): Envelope
    {
        $commuter = $this->alert->user?->name ?? 'A SafeRoute user';

        return new Envelope(
            subject: "URGENT SOS Alert from {$commuter} - SafeRoute",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.sos-alert-backup',
        );
    }
}
