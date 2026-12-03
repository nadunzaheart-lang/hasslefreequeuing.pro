<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class StaffCredentialsMail extends Mailable
{
    use SerializesModels;

    public function __construct(
        public string $staffName,
        public string $staffEmail,
        public string $plainPassword,
        public string $windowNumber
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your Registrar Queuing System Staff Account',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.staff-credentials',
            with: [
                'staffName' => $this->staffName,
                'staffEmail' => $this->staffEmail,
                'plainPassword' => $this->plainPassword,
                'windowNumber' => $this->windowNumber,
                'loginUrl' => url('/login'),
            ],
        );
    }
}