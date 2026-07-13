@php
$eventDate = 'December 22, 2026';
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RSVP Confirmation</title>
    <style>
        body { font-family: 'Georgia', serif; background: #f5f0e8; margin: 0; padding: 0; }
        .container { max-width: 600px; margin: 0 auto; background: white; }
        .header { background: #0d0d0d; color: white; padding: 3rem 2rem; text-align: center; }
        .header h1 { margin: 0; font-size: 2rem; font-weight: normal; letter-spacing: 2px; }
        .content { padding: 2.5rem; color: #333; line-height: 1.8; }
        .content h2 { font-size: 1.25rem; color: #0d0d0d; margin-top: 2rem; margin-bottom: 1rem; }
        .info-block { background: #faf7f2; border-left: 4px solid #c9a84c; padding: 1.5rem; margin: 1.5rem 0; }
        .info-row { display: flex; justify-content: space-between; padding: 0.75rem 0; border-bottom: 1px solid #e2d9c8; }
        .info-row:last-child { border-bottom: none; }
        .info-label { color: #6b6b6b; font-weight: 600; }
        .info-value { color: #0d0d0d; text-align: right; }
        .qr-section { text-align: center; margin: 2rem 0; background: #faf7f2; border-left: 4px solid #c9a84c; padding: 1.5rem; }
        .qr-token { margin: 1rem 0; font-family: monospace; background: white; padding: 1rem; word-break: break-all; color: #0d0d0d; border: 1px solid #e2d9c8; font-size: 0.85rem; font-weight: 600; }
        .btn { display: inline-block; background: #c9a84c; color: #0d0d0d; padding: 1rem 2rem; text-decoration: none; margin-top: 1.5rem; font-weight: 600; text-align: center; }
        .btn-secondary { background: #c9a84c; color: #0d0d0d; padding: 0.75rem 1.5rem; text-decoration: none; font-weight: 600; display: inline-block; }
        .footer { background: #1c1c1c; color: #999; padding: 2rem; text-align: center; font-size: 0.875rem; }
        .divider { height: 1px; background: #e2d9c8; margin: 2rem 0; }
        .accent-gold { color: #c9a84c; }
    </style>
</head>
<body>
    <div class="container">
        {{-- Header --}}
        <div class="header">
            <h1>Tochi & Manna</h1>
            <p style="margin-top: 0.5rem; letter-spacing: 1px; font-size: 0.9rem;">RSVP Confirmed</p>
        </div>

        {{-- Content --}}
        <div class="content">
            <p style="margin-top: 0;">Dear {{ $rsvp->full_name }},</p>

            <p>We are delighted to confirm that your RSVP for our wedding celebration has been received and recorded.</p>

            <h2>Your Response</h2>
            <div class="info-block">
                <div class="info-row">
                    <span class="info-label">Name</span>
                    <span class="info-value">{{ $rsvp->full_name }}</span>
                </div>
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
                            <span class="info-label">Additional Guests</span>
                            <span class="info-value">
                                @foreach ($rsvp->additional_guest_names as $name)
                                    {{ $name }}<br>
                                @endforeach
                            </span>
                        </div>
                    @endif
                @endif
                <div class="info-row">
                    <span class="info-label">Relationship</span>
                    <span class="info-value">{{ ucfirst($rsvp->relationship) }}</span>
                </div>
            </div>

            <h2>Event Details</h2>
            <div class="info-block">
                <p style="margin: 0 0 1rem;">
                    <strong>Tochi Odinaka Uzoigwe & Manna Obiajulu Ndubisi Onunkwo</strong>
                </p>
                <p style="margin: 0;">
                    📅 {{ $eventDate }}<br>
                    📍 {{ $eventLocation }}
                </p>
            </div>

            @if ($rsvp->attending && $rsvp->qr_token)
                <h2>Your Check-in Code</h2>
                <div class="qr-section">
                    <p style="margin: 0 0 1rem; color: #0d0d0d;">
                        Please save or print your check-in token below. You'll need it for quick check-in on the day of the celebration.
                    </p>
                    <p style="margin: 0.5rem 0 0; color: #6b6b6b; font-size: 0.875rem; font-weight: 600;">Your Check-in Token:</p>
                    <div class="qr-token">{{ $rsvp->qr_token }}</div>

                    <p style="margin-top: 1rem; text-align: center;">
                        <a href="{{ url('/qr/' . $rsvp->qr_token) }}" class="btn-secondary" style="border: 1px solid #c9a84c;">View & Download QR Code</a>
                    </p>

                    <p style="margin-top: 0.5rem; font-size: 0.875rem; color: #6b6b6b; text-align: center;">
                        Click the link above to view your QR code online or download for printing
                    </p>
                </div>
            @endif

            <div class="divider"></div>

            <h2>Need to Make Changes?</h2>
            <p>You can update your response anytime before the wedding by using your personal edit link.</p>
            
            <a href="{{ $editLink }}" class="btn">Update Your RSVP</a>

            <p style="margin-top: 2rem; color: #6b6b6b; font-size: 0.9rem;">
                If you have any questions or special accommodations needed, please don't hesitate to reach out.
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