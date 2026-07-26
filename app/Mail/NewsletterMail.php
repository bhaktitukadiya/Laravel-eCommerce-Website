<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewsletterMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $subjectText;
    public string $bodyMessage;

    /**
     * Create a new message instance.
     */
    public function __construct(string $subjectText, string $bodyMessage)
    {
        $this->subjectText = $subjectText;
        $this->bodyMessage = $bodyMessage;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->subjectText,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.newsletter',
            with: [
                'subjectText' => $this->subjectText,
                'bodyMessage' => $this->bodyMessage,
            ],
        );
    }
}
