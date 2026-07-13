<?php

namespace App\Livewire\Public;

use App\Models\GiftAccount;
use App\Models\GiftLink;
use App\Models\GiftTransaction;
use App\Models\Setting;
use App\Services\PaystackService;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Illuminate\Support\Facades\Log;

#[Layout('layouts.frontend')]
class GiftsPage extends Component
{
    public string $donor_name = '';
    public string $donor_email = '';
    public string $amount = '';
    public string $currency = 'NGN';

    protected function rules(): array
    {
        return [
            'donor_name' => 'required|max:100',
            'donor_email' => 'required|email|max:100',
            'amount' => 'required|numeric|min:100|max:999999999',
            'currency' => 'required|max:10',
        ];
    }

    public function initiatePaystackPayment(): void
    {
        $this->validate();

        $secretKey = config('services.paystack.secret_key');

        if (!$secretKey) {
            $this->dispatch('toast', message: 'Paystack is not configured. Contact support.', type: 'error');
            Log::error('Paystack Secret Key is missing');
            return;
        }

        try {
            // Create pending transaction
            $transaction = GiftTransaction::create([
                'donor_name' => $this->donor_name,
                'donor_email' => $this->donor_email,
                'amount' => $this->amount,
                'currency' => $this->currency,
                'gateway' => 'paystack',
                'reference' => 'PST_' . uniqid() . '_' . time(),
                'status' => 'pending',
            ]);

            Log::info('Paystack Payment Initiated', [
                'transaction_id' => $transaction->id,
                'reference' => $transaction->reference,
                'email' => $transaction->donor_email,
                'amount' => $transaction->amount,
                'currency' => $transaction->currency,
            ]);

            // Initialize Paystack service and process payment
            $paystackService = new PaystackService();
            
            $response = $paystackService->initializeTransaction([
                'email' => $transaction->donor_email,
                'amount' => (int) ($transaction->amount * 100), // Convert to kobo
                'reference' => $transaction->reference,
                'currency' => strtoupper($transaction->currency),
            ]);

            Log::info('Paystack API Response', [
                'status' => $response['status'] ?? false,
                'message' => $response['message'] ?? 'No message',
                'data' => $response['data'] ?? [],
            ]);

            if ($response['status'] === true && isset($response['data']['authorization_url'])) {
                $authorizationUrl = $response['data']['authorization_url'];
                Log::info('Redirecting to Paystack', ['url' => $authorizationUrl]);
                
                // Redirect to Paystack checkout
                $this->redirect($authorizationUrl, navigate: false);
                return;
            } else {
                Log::error('Paystack response status false or missing authorization_url', $response);
                $this->dispatch('toast', message: 'Failed to initialize payment. Please try again.', type: 'error');
                return;
            }

        } catch (\Exception $e) {
            Log::error('Paystack Exception', [
                'message' => $e->getMessage(),
                'code' => $e->getCode(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);
            $this->dispatch('toast', message: 'Error: ' . $e->getMessage(), type: 'error');
        }
    }

    public function render()
    {
        $settings = Setting::first();
        
        // Check both: config must have keys AND setting must be enabled
        $paystack_enabled = (bool) config('services.paystack.secret_key') 
            && ($settings?->gift_paystack_enabled ?? false);

        return view('livewire.public.gifts-page', [
            'accounts' => GiftAccount::where('enabled', true)->orderBy('sort_order')->get(),
            'links' => GiftLink::where('enabled', true)->orderBy('sort_order')->get(),
            'paystack_enabled' => $paystack_enabled,
        ]);
    }
}