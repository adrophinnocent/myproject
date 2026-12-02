<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BrochureDeliveryMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $customerName,
        public string $packageTitle,
        public string $packageUrl,
        public string $language = 'en',
        public ?string $pdfContent = null,
        public ?string $pdfFilename = null,
        public ?string $downloadUrl = null,
    ) {}

    public function envelope(): Envelope
    {
        $subject = ($this->language === 'sw')
            ? 'Broshua Yako ya Safari: '.$this->packageTitle.' — Twina Safaris'
            : 'Your Safari Brochure: '.$this->packageTitle.' — Twina Safaris';

        return new Envelope(
            subject: $subject,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.brochure-delivery',
        );
    }

    /**
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        if (! empty($this->pdfContent)) {
            $filename = $this->pdfFilename ?: 'Twina-Safaris-Brochure.pdf';

            return [
                Attachment::fromData(fn () => $this->pdfContent, $filename)
                    ->withMime('application/pdf'),
            ];
        }

        return [];
    }
}
