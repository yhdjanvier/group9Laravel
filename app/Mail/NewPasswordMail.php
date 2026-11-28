<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class NewPasswordMail extends Mailable
{
    public function __construct(public string $newPassword)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Your new password');
    }

    public function content(): Content
    {
        return new Content(view: 'emails.new-password');
    }
}
