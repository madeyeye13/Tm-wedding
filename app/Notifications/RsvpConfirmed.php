<?php

namespace App\Notifications;

use App\Models\Rsvp;
use App\Models\Setting;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class RsvpConfirmed extends Notification implements ShouldQueue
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
        $settings = Setting::current();

        $mail = (new MailMessage)
            ->subject($this->rsvp->attending
                ? "You're confirmed, {$this->rsvp->full_name}! 💍"
                : "We'll miss you, {$this->rsvp->full_name}"
            )
            ->greeting("Dear {$this->rsvp->full_name},");

        if ($this->rsvp->attending) {
            $mail->line("Thank you for confirming! We're so excited to celebrate with you.")
                ->line('**Your celebration details:**')
                ->line('Date: ' . $settings->wedding_date->format('l, F j, Y'))
                ->line('Time: ' . $settings->wedding_time->format('g:i A'))
                ->line('Venue: ' . $settings->wedding_venue)
                ->when($settings->reception_venue, fn ($m) => $m->line('Reception: ' . $settings->reception_venue))
                ->line("Party size confirmed: {$this->rsvp->totalHeadcount()} guest(s)")
                ->line('Please keep the QR code attached — you\'ll need it to check in on the day.')
                ->action('View or Edit Your RSVP', $this->rsvp->editUrl())
                ->salutation("With love,\n{$settings->groom_full_name} & {$settings->bride_full_name}");

            if ($this->rsvp->qr_token) {
                $absolutePath = \Illuminate\Support\Facades\Storage::disk('public')->path("qrcodes/rsvp-{$this->rsvp->id}.png");
                if (file_exists($absolutePath)) {
                    $mail->attach($absolutePath, ['as' => 'your-entry-qr-code.png', 'mime' => 'image/png']);
                }
            }
        } else {
            $mail->line("Thank you for letting us know. We're sorry you can't make it, but we appreciate you taking the time to respond.")
                ->line("If your plans change before the deadline, you're welcome to update your RSVP.")
                ->action('Update Your RSVP', $this->rsvp->editUrl())
                ->salutation("With love,\n{$settings->groom_full_name} & {$settings->bride_full_name}");
        }

        return $mail;
    }
}