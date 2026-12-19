<?php

namespace App\Mail;

use App\Models\SafetyReport;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ReportStatusMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $statusLabel,
        public string $address,
        public ?string $description = null,
    ) {
    }

    public static function fromReport(SafetyReport $report, string $statusLabel): self
    {
        return new self(
            statusLabel: $statusLabel,
            address: $report->address ?? 'Reported location',
            description: $report->description,
        );
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "SafeRoute: Your safety report was {$this->statusLabel}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.report-status',
        );
    }
}
