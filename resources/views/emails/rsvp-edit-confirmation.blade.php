<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RSVP Updated</title>
    <style>
        body { font-family: 'Georgia', serif; background: #f5f0e8; margin: 0; padding: 0; }
        .container { max-width: 600px; margin: 0 auto; background: white; }
        .header { background: #0d0d0d; color: white; padding: 3rem 2rem; text-align: center; }
        .header h1 { margin: 0; font-size: 2rem; font-weight: normal; letter-spacing: 2px; }
        .content { padding: 2.5rem; color: #333; line-height: 1.8; }
        .info-block { background: #faf7f2; border-left: 4px solid #c9a84c; padding: 1.5rem; margin: 1.5rem 0; }
        .info-row { display: flex; justify-content: space-between; padding: 0.75rem 0; border-bottom: 1px solid #e2d9c8; }
        .info-row:last-child { border-bottom: none; }
        .info-label { color: #6b6b6b; font-weight: 600; }
        .info-value { color: #0d0d0d; text-align: right; }
        .accent-gold { color: #c9a84c; }
        .footer { background: #1c1c1c; color: #999; padding: 2rem; text-align: center; font-size: 0.875rem; }
        .divider { height: 1px; background: #e2d9c8; margin: 2rem 0; }
        .btn { display: inline-block; background: #c9a84c; color: #0d0d0d; padding: 1rem 2rem; text-decoration: none; margin-top: 1rem; font-weight: 600; text-align: center; }
    </style>
</head>
<body>
    <div class="container">
        {{-- Header --}}
        <div class="header">
            <h1>Tochi & Manna</h1>
            <p style="margin-top: 0.5rem; letter-spacing: 1px; font-size: 0.9rem;">RSVP Updated</p>
        </div>

        {{-- Content --}}
        <div class="content">
            <p style="margin-top: 0;">Dear {{ $rsvp->full_name }},</p>

            <p>Your RSVP has been successfully updated. Your changes are now confirmed.</p>

            <h2 style="font-size: 1.25rem; color: #0d0d0d; margin-top: 2rem;">Updated Information</h2>
            <div class="info-block">
                <div class="info-row">
                    <span class="info-label">Attending</span>
                    <span class="info-value">
                        @if ($rsvp->attending)
                            <span class="accent-gold">✓ Yes</span>
                        @else
                            <span style="color: #999;">✗ Regrets</span>
                        @endif
                    </span>
                </div>
                @if ($rsvp->attending)
                    <div class="info-row">
                        <span class="info-label">Party Size</span>
                        <span class="info-value">{{ $rsvp->getTotalPartySize() }} {{ $rsvp->getTotalPartySize() === 1 ? 'person' : 'people' }}</span>
                    </div>
                    @if ($rsvp->additional_guest_names && count($rsvp->additional_guest_names) > 0)
                        <div class="info-row">
                            <span class="info-label">Guests</span>
                            <span class="info-value">
                                @foreach ($rsvp->additional_guest_names as $name)
                                    {{ $name }}<br>
                                @endforeach
                            </span>
                        </div>
                    @endif
                @endif
            </div>

            <h2 style="font-size: 1.25rem; color: #0d0d0d; margin-top: 2rem;">Event Details</h2>
            <div class="info-block">
                <p style="margin: 0 0 1rem;">
                    <strong>Tochi Odinaka Uzoigwe & Manna Obiajulu Ndubisi Onunkwo</strong>
                </p>
                <p style="margin: 0;">
                    📅 December 22, 2026<br>
                    📍 Cathedral Church of Good Shepherd, Enugu, Nigeria
                </p>
            </div>

            <div class="divider"></div>

            <p style="color: #6b6b6b; margin-bottom: 1.5rem;">
                If you need to make further changes, you can update your response anytime using your personal link. Thank you for being part of our celebration.
            </p>

            <p>With warm regards,<br><strong>Tochi & Manna</strong></p>
        </div>

        {{-- Footer --}}
        <div class="footer">
            <p style="margin: 0;">© 2026 Tochi & Manna Wedding. All rights reserved.</p>
            <p style="margin: 0.5rem 0 0;">This is an automated message, please do not reply to this email.</p>
        </div>
    </div>
</body>
</html>