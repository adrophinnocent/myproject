<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AdminBrochureLeadNotification extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $customerEmail,
        public string $packageTitle,
        public string $packageUrl,
        public ?string $downloadUrl = null,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New Brochure Download Request: '.$this->packageTitle,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.admin-brochure-lead-notification',
        );
    }
}
