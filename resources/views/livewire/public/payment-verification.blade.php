<div>
    <section class="py-20 px-6" style="background: var(--color-ivory);">
        <div class="max-w-md mx-auto text-center">

            @if($status === 'pending')
            {{-- Loading State --}}
            <div style="padding: 40px 20px;">
                <div class="flex justify-center mb-6">
                    <svg class="animate-spin w-16 h-16" style="color: var(--color-gold);" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                    </svg>
                </div>
                <h1 style="font-family: var(--font-serif); font-size: 28px; color: var(--color-obsidian); margin: 0 0 10px;">
                    Verifying Payment
                </h1>
                <p style="color: var(--color-muted); margin: 0;">
                    Please wait while we confirm your transaction with Paystack...
                </p>
            </div>

            @elseif($status === 'success')
            {{-- Success State --}}
            <div style="padding: 40px 20px;">
                <div class="flex justify-center mb-6">
                    <svg style="width: 80px; height: 80px; color: #22c55e;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h1 style="font-family: var(--font-serif); font-size: 28px; color: var(--color-obsidian); margin: 0 0 10px;">
                    Payment Successful! 💛
                </h1>
                <p style="color: var(--color-muted); margin: 0 0 20px; line-height: 1.6;">
                    Thank you so much for your generous gift. A confirmation email has been sent to <strong>{{ $transaction->donor_email }}</strong>.
                </p>

                @if($transaction)
                <div style="background: white; border: 1px solid var(--color-border); padding: 20px; border-radius: 4px; text-align: left; margin: 20px 0;">
                    <p style="margin: 0 0 12px; color: var(--color-muted); font-size: 14px;">
                        <strong>Amount:</strong> {{ $transaction->currency }} {{ number_format($transaction->amount, 2) }}
                    </p>
                    <p style="margin: 0 0 12px; color: var(--color-muted); font-size: 14px;">
                        <strong>Reference:</strong> {{ $transaction->reference }}
                    </p>
                    <p style="margin: 0; color: var(--color-muted); font-size: 14px;">
                        <strong>Date:</strong> {{ $transaction->created_at->format('M d, Y \a\t g:i A') }}
                    </p>
                </div>
                @endif

                <a href="/" style="display: inline-block; background: var(--color-gold); color: var(--color-obsidian); padding: 12px 24px; border-radius: 0; text-decoration: none; font-weight: 500; margin-top: 20px;">
                    Return Home
                </a>
            </div>

            @elseif($status === 'failed')
            {{-- Failed State --}}
            <div style="padding: 40px 20px;">
                <div class="flex justify-center mb-6">
                    <svg style="width: 80px; height: 80px; color: #ef4444;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4m0 4v.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h1 style="font-family: var(--font-serif); font-size: 28px; color: var(--color-obsidian); margin: 0 0 10px;">
                    Payment Failed
                </h1>
                <p style="color: var(--color-muted); margin: 0 0 20px; line-height: 1.6;">
                    Unfortunately, your payment could not be processed. Please try again or contact support.
                </p>

                <a href="/gifts" style="display: inline-block; background: var(--color-gold); color: var(--color-obsidian); padding: 12px 24px; border-radius: 0; text-decoration: none; font-weight: 500;">
                    Try Again
                </a>
            </div>

            @elseif($status === 'not_found')
            {{-- Not Found State --}}
            <div style="padding: 40px 20px;">
                <div class="flex justify-center mb-6">
                    <svg style="width: 80px; height: 80px; color: #f59e0b;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v2m0 4v2m0 0v.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h1 style="font-family: var(--font-serif); font-size: 28px; color: var(--color-obsidian); margin: 0 0 10px;">
                    Transaction Not Found
                </h1>
                <p style="color: var(--color-muted); margin: 0 0 20px; line-height: 1.6;">
                    We couldn't find this transaction in our records. This may be a temporary issue. Please check your email for a receipt.
                </p>

                <a href="/gifts" style="display: inline-block; background: var(--color-gold); color: var(--color-obsidian); padding: 12px 24px; border-radius: 0; text-decoration: none; font-weight: 500;">
                    Back to Gifts
                </a>
            </div>

            @else
            {{-- Error State --}}
            <div style="padding: 40px 20px;">
                <h1 style="font-family: var(--font-serif); font-size: 28px; color: var(--color-obsidian); margin: 0 0 10px;">
                    Something Went Wrong
                </h1>
                <p style="color: var(--color-muted); margin: 0 0 20px; line-height: 1.6;">
                    {{ $message }}
                </p>

                <a href="/gifts" style="display: inline-block; background: var(--color-gold); color: var(--color-obsidian); padding: 12px 24px; border-radius: 0; text-decoration: none; font-weight: 500;">
                    Back to Gifts
                </a>
            </div>
            @endif

        </div>
    </section>
</div>