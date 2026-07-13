<?php

namespace App\Mail;

use App\Models\GiftTransaction;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class GiftThankYouMail extends Mailable
{
    use Queueable, SerializesModels;

    public $transaction;

    public function __construct(GiftTransaction $transaction)
    {
        $this->transaction = $transaction;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Thank You for Your Gift - Tochi & Manna 💛',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.gift-thank-you',
            with: [
                'donor_name' => $this->transaction->donor_name,
                'amount' => $this->transaction->amount,
                'currency' => $this->transaction->currency,
                'reference' => $this->transaction->reference,
                'date' => $this->transaction->created_at->format('M d, Y'),
            ],
        );
    }
}