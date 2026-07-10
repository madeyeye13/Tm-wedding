<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Wedding Wish</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f5f5f5;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-top: 4px solid #C9A84C;
        }
        .header {
            padding: 40px 30px;
            text-align: center;
            background-color: #fafafa;
        }
        .header h1 {
            font-size: 28px;
            color: #0D0D0D;
            margin: 0;
            font-family: 'Cormorant Garamond', Georgia, serif;
            font-weight: 400;
        }
        .header p {
            color: #C9A84C;
            font-size: 12px;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            margin: 8px 0 0;
        }
        .divider {
            height: 1px;
            background-color: #E2D9C8;
            margin: 30px 30px 0;
        }
        .content {
            padding: 40px 30px;
        }
        .wish-card {
            background-color: #fafafa;
            border: 1px solid #E2D9C8;
            padding: 25px;
            margin: 20px 0;
        }
        .wish-name {
            font-size: 16px;
            font-weight: 600;
            color: #0D0D0D;
            margin: 0 0 10px;
        }
        .wish-message {
            font-size: 14px;
            color: #6B6B6B;
            margin: 0;
            line-height: 1.8;
            font-style: italic;
        }
        .wish-time {
            font-size: 12px;
            color: #999;
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px solid #E2D9C8;
        }
        .cta-section {
            margin: 30px 0;
            text-align: center;
        }
        .btn {
            display: inline-block;
            padding: 12px 30px;
            background-color: #C9A84C;
            color: #ffffff;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            margin: 10px 5px;
        }
        .btn:hover {
            background-color: #A07830;
        }
        .footer {
            background-color: #1C1C1C;
            color: #ffffff;
            padding: 30px;
            text-align: center;
            font-size: 12px;
        }
        .footer p {
            margin: 5px 0;
            color: #999;
        }
        .footer a {
            color: #C9A84C;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="container">
        {{-- Header --}}
        <div class="header">
            <h1>A Wish for You</h1>
            <p>New Message Received</p>
        </div>

        <div class="divider"></div>

        {{-- Content --}}
        <div class="content">
            <p style="color: #6B6B6B; margin-bottom: 20px;">
                A guest has shared their wishes and love for your special day. Here's what they wrote:
            </p>

            <div class="wish-card">
                <p class="wish-name">{{ $wish->name }}</p>
                <p class="wish-message">"{{ $wish->message }}"</p>
                <p class="wish-time">{{ $wish->created_at->format('M d, Y \a\t h:i A') }}</p>
            </div>

            <p style="color: #6B6B6B; margin-top: 30px;">
                This wish is waiting for your review. Once approved, it will be displayed on your wedding website for all guests to see.
            </p>

            <div class="cta-section">
                <a href="{{ route('admin.dashboard') }}" class="btn">Review in Admin</a>
            </div>
        </div>

        {{-- Footer --}}
        <div class="footer">
            <p>Tochi & Manna Wedding | {{ \Carbon\Carbon::now()->format('Y') }}</p>
            <p>This is an automated message. Please do not reply to this email.</p>
        </div>
    </div>
</body>
</html>