<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Collection;

class WeeklyRouteDigestMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * @param Collection<int, array{route_name: string, reports: Collection}> $routeDigests
     */
    public function __construct(
        public User $user,
        public Collection $routeDigests,
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'SafeRoute: Weekly safety digest for your saved routes',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.weekly-route-digest',
        );
    }
}
