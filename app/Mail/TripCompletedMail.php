<?php

namespace App\Mail;

use App\Models\Trip;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TripCompletedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Trip $trip)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'SafeRoute: Trip completed safely',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.trip-completed',
        );
    }
}
