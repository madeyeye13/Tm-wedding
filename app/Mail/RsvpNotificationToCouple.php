<?php

namespace App\Mail;

use App\Models\Rsvp;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class RsvpNotificationToCouple extends Mailable
{
    public function __construct(public Rsvp $rsvp, public string $action = 'created') {}

    public function envelope(): Envelope
    {
        $subject = $this->action === 'created' 
            ? "New RSVP: {$this->rsvp->full_name}"
            : "RSVP Updated: {$this->rsvp->full_name}";

        return new Envelope(subject: $subject);
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.rsvp-notification-couple',
            with: [
                'rsvp' => $this->rsvp,
                'action' => $this->action,
                'adminLink' => route('admin.rsvps', [], false), // TODO: create this route
            ],
        );
    }
}