<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RSVP Notification</title>
    <style>
        body { font-family: 'Georgia', serif; background: #f5f0e8; margin: 0; padding: 0; }
        .container { max-width: 600px; margin: 0 auto; background: white; }
        .header { background: #0d0d0d; color: white; padding: 2rem; text-align: center; }
        .header h2 { margin: 0; font-size: 1.5rem; font-weight: normal; }
        .content { padding: 2rem; color: #333; line-height: 1.8; }
        .info-block { background: #faf7f2; border-left: 4px solid #c9a84c; padding: 1.5rem; margin: 1.5rem 0; }
        .info-row { display: flex; justify-content: space-between; padding: 0.5rem 0; }
        .info-label { color: #6b6b6b; font-weight: 600; }
        .info-value { color: #0d0d0d; text-align: right; }
        .accent-gold { color: #c9a84c; }
        .footer { background: #1c1c1c; color: #999; padding: 1.5rem; text-align: center; font-size: 0.8rem; }
    </style>
</head>
<body>
    <div class="container">
        {{-- Header --}}
        <div class="header">
            <h2>
                @if ($action === 'created')
                    New RSVP Response
                @else
                    RSVP Updated
                @endif
            </h2>
        </div>

        {{-- Content --}}
        <div class="content">
            <p>Dear Tochi & Manna,</p>

            @if ($action === 'created')
                <p><strong>{{ $rsvp->full_name }}</strong> has submitted their RSVP response.</p>
            @else
                <p><strong>{{ $rsvp->full_name }}</strong> has updated their RSVP response.</p>
            @endif

            <div class="info-block">
                <div class="info-row">
                    <span class="info-label">Guest Name</span>
                    <span class="info-value">{{ $rsvp->full_name }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Email</span>
                    <span class="info-value">{{ $rsvp->email }}</span>
                </div>
                @if ($rsvp->phone)
                    <div class="info-row">
                        <span class="info-label">Phone</span>
                        <span class="info-value">{{ $rsvp->phone }}</span>
                    </div>
                @endif
                <div class="info-row">
                    <span class="info-label">Relationship</span>
                    <span class="info-value">{{ ucfirst($rsvp->relationship) }}</span>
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
                @if ($rsvp->message)
                    <div style="margin-top: 1rem; padding-top: 1rem; border-top: 1px solid #e2d9c8;">
                        <p style="margin: 0 0 0.5rem; color: #6b6b6b; font-weight: 600;">Message</p>
                        <p style="margin: 0;">{{ $rsvp->message }}</p>
                    </div>
                @endif
            </div>

            <p style="margin-top: 2rem;">
                <a href="#" style="color: #c9a84c; text-decoration: none; font-weight: 600;">View all RSVPs in admin →</a>
            </p>
        </div>

        {{-- Footer --}}
        <div class="footer">
            <p style="margin: 0;">© 2026 Tochi & Manna Wedding. Management System</p>
        </div>
    </div>
</body>
</html>