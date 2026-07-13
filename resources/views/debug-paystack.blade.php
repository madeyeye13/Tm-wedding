<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paystack Configuration Debug</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            max-width: 800px;
            margin: 40px auto;
            padding: 20px;
            background: #f5f5f5;
        }
        .card {
            background: white;
            border-radius: 8px;
            padding: 24px;
            margin-bottom: 20px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        .status {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 16px;
            margin: 12px 0;
        }
        .status.ok {
            color: #22c55e;
        }
        .status.error {
            color: #ef4444;
        }
        .icon {
            font-size: 20px;
        }
        code {
            background: #f0f0f0;
            padding: 4px 8px;
            border-radius: 4px;
            font-family: monospace;
        }
        .warning {
            background: #fef3c7;
            border-left: 4px solid #f59e0b;
            padding: 12px;
            border-radius: 4px;
            margin: 16px 0;
        }
        .steps {
            list-style: decimal;
            margin-left: 20px;
        }
        .steps li {
            margin: 12px 0;
            line-height: 1.6;
        }
    </style>
</head>
<body>
    <h1>🔧 Paystack Configuration Debug</h1>

    <div class="card">
        <h2>Configuration Status</h2>
        
        <div class="status {{ $public_key_set ? 'ok' : 'error' }}">
            <span class="icon">{{ $public_key_set ? '✅' : '❌' }}</span>
            <strong>Public Key:</strong> {{ $public_key_preview }}
        </div>

        <div class="status {{ $secret_key_set ? 'ok' : 'error' }}">
            <span class="icon">{{ $secret_key_set ? '✅' : '❌' }}</span>
            <strong>Secret Key:</strong> {{ $secret_key_preview }}
        </div>

        @if(!$public_key_set || !$secret_key_set)
        <div class="warning">
            ⚠️ <strong>Configuration Incomplete!</strong><br>
            Both PAYSTACK_PUBLIC_KEY and PAYSTACK_SECRET_KEY must be set in your .env file.
        </div>
        @endif
    </div>

    <div class="card">
        <h2>Setup Instructions</h2>
        <ol class="steps">
            <li>
                Get your keys from: <a href="https://dashboard.paystack.com/settings/developer" target="_blank">https://dashboard.paystack.com/settings/developer</a>
            </li>
            <li>
                Add to your <code>.env</code> file:
                <pre style="background:#f0f0f0;padding:12px;border-radius:4px;margin:12px 0;overflow-x:auto;">PAYSTACK_PUBLIC_KEY=pk_test_xxxxxxxxxxxxx
PAYSTACK_SECRET_KEY=sk_test_xxxxxxxxxxxxx</pre>
            </li>
            <li>
                Clear Laravel caches:
                <pre style="background:#f0f0f0;padding:12px;border-radius:4px;margin:12px 0;overflow-x:auto;">php artisan config:clear
php artisan cache:clear
php artisan config:cache</pre>
            </li>
            <li>
                Restart your Laravel server
            </li>
            <li>
                Visit <a href="/gifts">/gifts</a> and test the payment form
            </li>
            <li>
                Check logs for debugging:
                <pre style="background:#f0f0f0;padding:12px;border-radius:4px;margin:12px 0;overflow-x:auto;">tail -f storage/logs/laravel.log</pre>
            </li>
        </ol>
    </div>

    <div class="card">
        <h2>Test Payment Details (Test Mode Only)</h2>
        <p><strong>Card Number:</strong> <code>4084 0343 5010 3051</code></p>
        <p><strong>Expiry:</strong> Any future date (e.g., 05/25)</p>
        <p><strong>CVV:</strong> Any 3 digits (e.g., 123)</p>
        <p><strong>OTP:</strong> <code>123456</code></p>
    </div>

    <div class="card">
        <h2>Manual API Test</h2>
        <p>Test your keys directly with curl:</p>
        <pre style="background:#f0f0f0;padding:12px;border-radius:4px;overflow-x:auto;">curl -X POST https://api.paystack.co/transaction/initialize \
  -H "Authorization: Bearer sk_test_YOUR_SECRET_KEY" \
  -H "Content-Type: application/json" \
  -d '{
    "email":"test@example.com",
    "amount":500000,
    "reference":"test123",
    "currency":"NGN"
  }'</pre>
        <p>This should return a response with <code>authorization_url</code> inside <code>data</code> object.</p>
    </div>

    <div style="margin-top: 40px; padding-top: 20px; border-top: 1px solid #e0e0e0; color: #666;">
        <p>If you still have issues after setup, check your Laravel logs at <code>storage/logs/laravel.log</code> for error details.</p>
    </div>
</body>
</html>