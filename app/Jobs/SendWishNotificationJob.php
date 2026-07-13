<?php

namespace App\Jobs;

use App\Models\Wish;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendWishNotificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public Wish $wish)
    {
    }

    public function handle(): void
    {
        $coupleEmail = 'mikkygraphix14@gmail.com';

        Mail::send('emails.new-wish-notification', [
            'wish' => $this->wish,
        ], function ($message) use ($coupleEmail) {
            $message->to($coupleEmail)
                ->subject('New Wedding Wish Received 💛');
        });
    }
}