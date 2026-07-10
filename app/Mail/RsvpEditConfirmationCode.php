<?php

namespace App\Mail;

use App\Models\Rsvp;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class RsvpEditConfirmationCode extends Mailable
{
    public function __construct(public string $code, public Rsvp $rsvp) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Confirm Your RSVP Changes — Tochi & Manna Wedding',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.rsvp-edit-confirmation-code',
            with: [
                'code' => $this->code,
                'rsvp' => $this->rsvp,
            ],
        );
    }
}