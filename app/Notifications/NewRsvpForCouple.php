<?php

namespace App\Notifications;

use App\Models\Rsvp;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewRsvpForCouple extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Rsvp $rsvp)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $status = $this->rsvp->attending ? 'is attending 🎉' : 'cannot make it';

        return (new MailMessage)
            ->subject("New RSVP: {$this->rsvp->full_name} {$status}")
            ->greeting('New RSVP received')
            ->line("**{$this->rsvp->full_name}** ({$this->rsvp->relationship->label()}) has responded.")
            ->line('Email: ' . $this->rsvp->email)
            ->when($this->rsvp->phone, fn ($m) => $m->line('Phone: ' . $this->rsvp->phone))
            ->line('Attending: ' . ($this->rsvp->attending ? 'Yes' : 'No'))
            ->when($this->rsvp->attending, fn ($m) => $m->line("Total party size: {$this->rsvp->totalHeadcount()}"))
            ->when($this->rsvp->message, fn ($m) => $m->line('Message: "' . $this->rsvp->message . '"'))
            ->action('View in Admin Dashboard', url('/admin/rsvps'));
    }
}