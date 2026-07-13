<?php

namespace App\Jobs;

use App\Mail\GiftThankYouMail;
use App\Models\GiftTransaction;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class SendGiftThankYouEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $transaction;

    public function __construct(GiftTransaction $transaction)
    {
        $this->transaction = $transaction;
    }

    public function handle(): void
    {
        try {
            Mail::to($this->transaction->donor_email)
                ->send(new GiftThankYouMail($this->transaction));

            Log::info('Gift thank you email sent', [
                'transaction_id' => $this->transaction->id,
                'email' => $this->transaction->donor_email,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to send gift thank you email', [
                'transaction_id' => $this->transaction->id,
                'error' => $e->getMessage(),
            ]);
        }
    }
}