<div>
    {{-- Hero Section --}}
    <section class="py-20 md:py-24 bg-white border-b border-border">
        <div class="container-tight px-gutter text-center">
            <p class="section-eyebrow mb-3">Welcome to the Celebration</p>
            <h1 style="font-family: var(--font-serif); font-size: clamp(2rem, 5vw, 3rem); color: var(--color-obsidian); margin-bottom: 1rem;">
                Check-in
            </h1>
            <p style="color: var(--color-muted); font-size: 0.9375rem; line-height: 1.8; max-width: 500px; margin-left: auto; margin-right: auto;">
                Your QR code has been scanned. Our staff will complete your check-in at the venue entrance.
            </p>
        </div>
    </section>

    {{-- Content Section --}}
    <section class="section-gutter bg-ivory">
        <div class="container-tight">
            <div style="max-width: 500px; margin: 0 auto;">
                @if ($errorMessage)
                    {{-- Error State --}}
                    <div style="background: white; border: 1px solid var(--color-border); padding: 2.5rem; text-align: center;">
                        <p style="font-size: 2rem; margin: 0 0 1rem;">⚠</p>
                        <h2 style="font-family: var(--font-serif); font-size: 1.5rem; color: var(--color-obsidian); margin-bottom: 1rem;">
                            Invalid Code
                        </h2>
                        <p style="color: var(--color-muted); margin-bottom: 2rem;">
                            {{ $errorMessage }}
                        </p>
                        <a href="/" class="btn-gold">Return Home</a>
                    </div>
                @elseif ($rsvp)
                    {{-- Guest Info Display --}}
                    <div style="background: white; border: 1px solid var(--color-border); padding: 2.5rem;">
                        {{-- Status Badge --}}
                        @if ($rsvp->isCheckedIn())
                            <div style="background: #f0fdf4; border: 1px solid #86efac; padding: 1rem; margin-bottom: 1.5rem; text-align: center;">
                                <p style="color: #166534; font-weight: 600; margin: 0;">
                                    ✓ Already checked in
                                </p>
                                <p style="color: #6b6b6b; font-size: 0.875rem; margin: 0.5rem 0 0;">
                                    Thank you for attending!
                                </p>
                            </div>
                        @else
                            <div style="background: #fef3c7; border: 1px solid #fcd34d; padding: 1rem; margin-bottom: 1.5rem; text-align: center;">
                                <p style="color: #92400e; font-weight: 600; margin: 0;">
                                    ⏳ Pending check-in
                                </p>
                                <p style="color: #92400e; font-size: 0.875rem; margin: 0.5rem 0 0;">
                                    Please proceed to the entrance for staff check-in
                                </p>
                            </div>
                        @endif

                        {{-- Guest Information --}}
                        <h2 style="font-family: var(--font-serif); font-size: 1.75rem; color: var(--color-obsidian); margin: 0 0 0.5rem;">
                            {{ $rsvp->full_name }}
                        </h2>
                        <p style="color: var(--color-muted); font-size: 0.9375rem; margin-bottom: 1.5rem;">
                            {{ ucfirst($rsvp->relationship) }} of the couple
                        </p>

                        {{-- Party Details --}}
                        <div style="background: var(--color-ivory); border: 1px solid var(--color-border); padding: 1.5rem; margin-bottom: 1.5rem;">
                            <div style="display: flex; justify-content: space-between; padding: 0.75rem 0; border-bottom: 1px solid var(--color-border);">
                                <span style="color: #6b6b6b;">Party Size</span>
                                <span style="font-weight: 600; color: var(--color-gold);">
                                    {{ $rsvp->getTotalPartySize() }} {{ $rsvp->getTotalPartySize() === 1 ? 'person' : 'people' }}
                                </span>
                            </div>

                            @if ($rsvp->additional_guest_names && count($rsvp->additional_guest_names) > 0)
                                <div style="margin-top: 1rem; padding-top: 1rem;">
                                    <p style="color: #6b6b6b; font-size: 0.875rem; text-transform: uppercase; letter-spacing: 0.05em; margin: 0 0 0.75rem;">Guests Accompanying</p>
                                    <ul style="list-style: none; padding: 0; margin: 0;">
                                        @foreach ($rsvp->additional_guest_names as $name)
                                            <li style="padding: 0.5rem 0; color: #333;">• {{ $name }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            @if ($rsvp->phone)
                                <div style="margin-top: 1rem; padding-top: 1rem; border-top: 1px solid var(--color-border);">
                                    <p style="color: #6b6b6b; font-size: 0.875rem; margin: 0;">
                                        Contact: {{ $rsvp->phone }}
                                    </p>
                                </div>
                            @endif
                        </div>

                        {{-- Instructions --}}
                        <div style="background: #f5f0e8; border-left: 4px solid var(--color-gold); padding: 1.5rem; margin-bottom: 1.5rem;">
                            <p style="color: #6b6b6b; font-size: 0.9375rem; margin: 0;">
                                <strong>Next Steps:</strong><br>
                                Please show this QR code to our staff at the venue entrance. They will verify your information and complete your check-in.
                            </p>
                        </div>

                        {{-- Check-in Button (Disabled) --}}
                        <button
                            disabled
                            class="btn-gold w-full"
                            style="min-height: 2.75rem; opacity: 0.6; cursor: not-allowed;"
                        >
                            Check-in (Staff Only)
                        </button>

                        {{-- Help Text --}}
                        <p style="color: var(--color-muted); font-size: 0.875rem; text-align: center; margin-top: 1.5rem;">
                            If you have questions, please ask our venue staff.
                        </p>
                    </div>
                @else
                    {{-- Loading State --}}
                    <div style="background: white; border: 1px solid var(--color-border); padding: 2.5rem; text-align: center;">
                        <p style="color: var(--color-muted);">Loading...</p>
                    </div>
                @endif
            </div>
        </div>
    </section>
</div>