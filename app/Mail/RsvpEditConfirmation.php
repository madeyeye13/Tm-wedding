<?php

namespace App\Mail;

use App\Models\Rsvp;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class RsvpEditConfirmation extends Mailable
{
    public function __construct(public Rsvp $rsvp) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your RSVP Has Been Updated — Tochi & Manna Wedding',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.rsvp-edit-confirmation',
            with: [
                'rsvp' => $this->rsvp,
                'editLink' => route('rsvp.edit', $this->rsvp->edit_token),
                'eventLocation' => 'Cathedral Church of Good Shepherd, Enugu, Nigeria',
            ],
        );
    }
}