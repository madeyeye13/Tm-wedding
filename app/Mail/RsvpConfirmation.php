<?php

namespace App\Mail;

use App\Models\Rsvp;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class RsvpConfirmation extends Mailable
{
    public function __construct(public Rsvp $rsvp) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your RSVP Confirmed — Tochi & Manna Wedding',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.rsvp-confirmation',
            with: [
                'rsvp' => $this->rsvp,
                'editLink' => url('/rsvp/' . $this->rsvp->edit_token . '/edit'),
                'eventLocation' => 'Cathedral Church of Good Shepherd, Enugu, Nigeria',
            ],
        );
    }
}