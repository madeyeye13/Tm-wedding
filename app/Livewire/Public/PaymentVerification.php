<?php

namespace App\Livewire\Public;

use App\Models\GiftTransaction;
use App\Services\PaystackService;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Illuminate\Support\Facades\Log;

#[Layout('layouts.frontend')]
class PaymentVerification extends Component
{
    public $reference;
    public $transaction;
    public $verified = false;
    public $status = 'pending';
    public $message = '';

    public function mount($reference)
    {
        $this->reference = $reference;
        $this->verifyPayment();
    }

    public function verifyPayment()
    {
        try {
            // Find transaction in DB
            $this->transaction = GiftTransaction::where('reference', $this->reference)->first();

            if (!$this->transaction) {
                $this->status = 'not_found';
                $this->message = 'Transaction not found. Please contact support.';
                return;
            }

            // Check if already verified
            if ($this->transaction->status === 'success') {
                $this->status = 'success';
                $this->verified = true;
                $this->message = 'Your payment was successful!';
                return;
            }

            if ($this->transaction->status === 'failed') {
                $this->status = 'failed';
                $this->message = 'Your payment failed. Please try again.';
                return;
            }

            // Verify with Paystack API
            $paystackService = new PaystackService();
            $response = $paystackService->verifyTransaction($this->reference);

            Log::info('Payment Verification', [
                'reference' => $this->reference,
                'response_status' => $response['status'] ?? false,
            ]);

            if ($response['status'] === true && $response['data']['status'] === 'success') {
                // Update transaction
                $this->transaction->update(['status' => 'success']);

                // Send thank you email
                dispatch(new \App\Jobs\SendGiftThankYouEmail($this->transaction));

                $this->status = 'success';
                $this->verified = true;
                $this->message = 'Your payment was successful!';
            } else {
                $this->status = 'pending';
                $this->message = 'Verifying your payment. Please wait...';
            }

        } catch (\Exception $e) {
            Log::error('Payment verification error', [
                'reference' => $this->reference,
                'error' => $e->getMessage(),
            ]);
            $this->status = 'error';
            $this->message = 'An error occurred. Please try again later.';
        }
    }

    public function render()
    {
        return view('livewire.public.payment-verification');
    }
}