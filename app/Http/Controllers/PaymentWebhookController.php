<?php

namespace App\Http\Controllers;

use App\Models\GiftTransaction;
use App\Services\PaystackService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaystackWebhookController extends Controller
{
    public function handle(Request $request)
    {
        $signature = $request->header('X-Paystack-Signature');
        $body = $request->getContent();

        // Verify webhook signature
        $hash = hash_hmac(
            'sha512',
            $body,
            config('services.paystack.secret_key')
        );

        if ($hash !== $signature) {
            Log::warning('Invalid Paystack webhook signature');
            return response()->json(['status' => false, 'message' => 'Invalid signature'], 401);
        }

        $event = $request->json();
        Log::info('Paystack Webhook Received', ['event' => $event['event'] ?? 'unknown']);

        // Handle different webhook events
        if ($event['event'] === 'charge.success') {
            return $this->handleChargeSuccess($event['data']);
        }

        if ($event['event'] === 'charge.failed') {
            return $this->handleChargeFailed($event['data']);
        }

        return response()->json(['status' => true]);
    }

    private function handleChargeSuccess($data)
    {
        $reference = $data['reference'] ?? null;

        if (!$reference) {
            Log::error('Paystack webhook: No reference provided');
            return response()->json(['status' => false]);
        }

        // Find transaction
        $transaction = GiftTransaction::where('reference', $reference)->first();

        if (!$transaction) {
            Log::warning('Paystack webhook: Transaction not found', ['reference' => $reference]);
            return response()->json(['status' => true]); // Still respond 200 to Paystack
        }

        // Verify with Paystack API
        $paystackService = new PaystackService();
        $verification = $paystackService->verifyTransaction($reference);

        if ($verification['status'] === true && $verification['data']['status'] === 'success') {
            // Update transaction status
            $transaction->update([
                'status' => 'success',
            ]);

            Log::info('Gift Transaction Successful', [
                'transaction_id' => $transaction->id,
                'reference' => $reference,
                'amount' => $transaction->amount,
                'donor_email' => $transaction->donor_email,
            ]);

            // Send thank you email
            dispatch(new \App\Jobs\SendGiftThankYouEmail($transaction));

            return response()->json(['status' => true]);
        }

        Log::error('Paystack verification failed', ['reference' => $reference, 'response' => $verification]);
        return response()->json(['status' => true]);
    }

    private function handleChargeFailed($data)
    {
        $reference = $data['reference'] ?? null;

        if (!$reference) {
            Log::error('Paystack webhook: No reference provided for failed charge');
            return response()->json(['status' => false]);
        }

        $transaction = GiftTransaction::where('reference', $reference)->first();

        if ($transaction) {
            $transaction->update(['status' => 'failed']);

            Log::info('Gift Transaction Failed', [
                'transaction_id' => $transaction->id,
                'reference' => $reference,
            ]);
        }

        return response()->json(['status' => true]);
    }
}