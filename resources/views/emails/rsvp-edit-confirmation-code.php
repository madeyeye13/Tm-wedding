<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirm Your Changes</title>
    <style>
        body { font-family: 'Georgia', serif; background: #f5f0e8; margin: 0; padding: 0; }
        .container { max-width: 600px; margin: 0 auto; background: white; }
        .header { background: #0d0d0d; color: white; padding: 3rem 2rem; text-align: center; }
        .header h1 { margin: 0; font-size: 2rem; font-weight: normal; letter-spacing: 2px; }
        .content { padding: 2.5rem; color: #333; line-height: 1.8; }
        .code-block { background: #faf7f2; border: 2px solid #c9a84c; padding: 2rem; text-align: center; margin: 2rem 0; }
        .code-block .code { font-family: 'Courier New', monospace; font-size: 2rem; letter-spacing: 0.2em; color: #c9a84c; font-weight: bold; }
        .info-block { background: #f5f0e8; border-left: 4px solid #c9a84c; padding: 1.5rem; margin: 1.5rem 0; }
        .footer { background: #1c1c1c; color: #999; padding: 2rem; text-align: center; font-size: 0.875rem; }
        .divider { height: 1px; background: #e2d9c8; margin: 2rem 0; }
    </style>
</head>
<body>
    <div class="container">
        {{-- Header --}}
        <div class="header">
            <h1>Tochi & Manna</h1>
            <p style="margin-top: 0.5rem; letter-spacing: 1px; font-size: 0.9rem;">Confirm Your Changes</p>
        </div>

        {{-- Content --}}
        <div class="content">
            <p style="margin-top: 0;">Dear {{ $rsvp->full_name }},</p>

            <p>You've requested to update your RSVP. To confirm these changes, please use the verification code below.</p>

            <div class="code-block">
                <p style="margin: 0 0 1rem; color: #6b6b6b; font-size: 0.875rem; text-transform: uppercase;">Verification Code</p>
                <div class="code">{{ $code }}</div>
                <p style="margin: 1rem 0 0; color: #999; font-size: 0.8rem;">This code expires in 30 minutes</p>
            </div>

            <div class="info-block">
                <p style="margin: 0 0 1rem;">
                    <strong>If you did not request this change,</strong> you can safely ignore this email. Your RSVP will remain unchanged.
                </p>
            </div>

            <p style="color: #6b6b6b; font-size: 0.9rem;">
                For security purposes, this code is single-use and will expire shortly. If you need a new code, please return to your RSVP edit link.
            </p>

            <p style="margin-top: 2rem;">Regards,<br><strong>Tochi & Manna</strong></p>
        </div>

        {{-- Footer --}}
        <div class="footer">
            <p style="margin: 0;">© 2026 Tochi & Manna Wedding. All rights reserved.</p>
            <p style="margin: 0.5rem 0 0;">This is an automated message, please do not reply to this email.</p>
        </div>
    </div>
</body>
</html>