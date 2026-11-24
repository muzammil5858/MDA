<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class TemporaryPasswordMail extends Mailable
{
    public function __construct(public string $temporaryPassword) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'MDA Temporary Password');
    }

    public function content(): Content
    {
        return new Content(text: 'emails.temporary-password');
    }
}
