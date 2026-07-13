<div style="background: linear-gradient(135deg, var(--color-ivory), white); min-height: 100vh; padding: 3rem 1rem;">
    <section style="max-width: 600px; margin: 0 auto;">
        <div style="text-align: center; margin-bottom: 3rem;">
            <h1 style="font-family: var(--font-serif); font-size: 2.5rem; color: var(--color-obsidian); margin: 0 0 0.5rem;">Tochi & Manna</h1>
            <p style="color: var(--color-muted); font-size: 0.9375rem; letter-spacing: 0.1em; text-transform: uppercase;">RSVP</p>
        </div>

        <div style="background: white; border: 1px solid var(--color-border); padding: 2.5rem; box-shadow: 0 2px 8px rgba(0,0,0,0.06);">
            <div wire:loading.class="opacity-50 pointer-events-none" class="transition-opacity">
                {{-- Step 1: Email Lookup --}}
                @if ($step === 'email')
                    <div>
                        <h2 style="font-family: var(--font-serif); font-size: 1.5rem; color: var(--color-obsidian); margin-bottom: 0.5rem;">Let's Start</h2>
                        <p style="color: var(--color-muted); margin-bottom: 2rem;">Enter your email to begin your RSVP.</p>

                        <form wire:submit.prevent="checkEmail" class="space-y-5">
                            <div>
                                <label style="display: block; font-weight: 600; color: var(--color-obsidian); margin-bottom: 0.5rem; font-size: 0.9375rem;">Email Address</label>
                                <input
                                    type="email"
                                    wire:model="email"
                                    placeholder="you@example.com"
                                    style="width: 100%; padding: 0.75rem; border: 1px solid var(--color-border); background: white; font-size: 0.9375rem; font-family: inherit;"
                                />
                                @error('email') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            <button
                                type="submit"
                                wire:loading.attr="disabled"
                                class="btn-gold w-full"
                                style="min-height: 2.75rem;"
                            >
                                <span wire:loading.remove>Continue</span>
                                <span wire:loading>Checking...</span>
                            </button>
                        </form>
                    </div>
                @endif

                {{-- Step 2: Personal Details --}}
                @if ($step === 'details')
                    <div>
                        <button type="button" wire:click="previousStep" style="background: none; border: none; color: var(--color-gold); cursor: pointer; font-weight: 600; padding: 0; margin-bottom: 1.5rem;">← Back</button>
                        <h2 style="font-family: var(--font-serif); font-size: 1.5rem; color: var(--color-obsidian); margin-bottom: 0.5rem;">Your Details</h2>
                        <p style="color: var(--color-muted); margin-bottom: 2rem;">Help us know who you are.</p>

                        <form wire:submit.prevent="nextStep" class="space-y-5">
                            <div>
                                <label style="display: block; font-weight: 600; color: var(--color-obsidian); margin-bottom: 0.5rem; font-size: 0.9375rem;">Full Name</label>
                                <input
                                    type="text"
                                    wire:model="full_name"
                                    placeholder="Your full name"
                                    style="width: 100%; padding: 0.75rem; border: 1px solid var(--color-border); background: white; font-size: 0.9375rem; font-family: inherit;"
                                />
                                @error('full_name') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label style="display: block; font-weight: 600; color: var(--color-obsidian); margin-bottom: 0.5rem; font-size: 0.9375rem;">Phone Number (Optional)</label>
                                <input
                                    type="tel"
                                    wire:model="phone"
                                    placeholder="+234..."
                                    style="width: 100%; padding: 0.75rem; border: 1px solid var(--color-border); background: white; font-size: 0.9375rem; font-family: inherit;"
                                />
                                @error('phone') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label style="display: block; font-weight: 600; color: var(--color-obsidian); margin-bottom: 0.5rem; font-size: 0.9375rem;">Relationship</label>
                                <select
                                    wire:model="relationship"
                                    style="width: 100%; padding: 0.75rem; border: 1px solid var(--color-border); background: white; font-size: 0.9375rem; font-family: inherit; cursor: pointer;"
                                >
                                    <option value="">Select...</option>
                                    <option value="family">Family</option>
                                    <option value="friend">Friend</option>
                                    <option value="colleague">Colleague</option>
                                    <option value="other">Other</option>
                                </select>
                                @error('relationship') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                                <button type="button" wire:click="previousStep" class="btn-outline-gold" style="padding: 0.75rem;">Back</button>
                                <button type="submit" class="btn-gold" style="padding: 0.75rem;">
                                    <span wire:loading.remove>Next</span>
                                    <span wire:loading>Loading...</span>
                                </button>
                            </div>
                        </form>
                    </div>
                @endif

                {{-- Step 3: Attendance --}}
                @if ($step === 'attendance')
                    <div>
                        <button type="button" wire:click="previousStep" style="background: none; border: none; color: var(--color-gold); cursor: pointer; font-weight: 600; padding: 0; margin-bottom: 1.5rem;">← Back</button>
                        <h2 style="font-family: var(--font-serif); font-size: 1.5rem; color: var(--color-obsidian); margin-bottom: 0.5rem;">Will You Attend?</h2>
                        <p style="color: var(--color-muted); margin-bottom: 2rem;">Your response helps us plan the celebration.</p>

                        <div style="display: flex; gap: 1rem; margin-bottom: 2rem;">
                            <button
                                type="button"
                                wire:click="$set('attending', true)"
                                style="flex: 1; padding: 1.5rem; border: 2px solid {{ $attending ? 'var(--color-gold)' : 'var(--color-border)' }}; background: {{ $attending ? 'var(--color-ivory)' : 'white' }}; cursor: pointer; text-align: center; font-weight: 600; color: var(--color-obsidian); transition: all 0.3s;"
                            >
                                ✓ Yes, I'll Be There
                            </button>
                            <button
                                type="button"
                                wire:click="$set('attending', false)"
                                style="flex: 1; padding: 1.5rem; border: 2px solid {{ !$attending ? 'var(--color-gold)' : 'var(--color-border)' }}; background: {{ !$attending ? 'var(--color-ivory)' : 'white' }}; cursor: pointer; text-align: center; font-weight: 600; color: var(--color-obsidian); transition: all 0.3s;"
                            >
                                ✗ Sorry, Can't Make It
                            </button>
                        </div>

                        @if ($attending)
                            <form wire:submit.prevent="nextStep" class="space-y-5">
                                <div>
                                    <label style="display: block; font-weight: 600; color: var(--color-obsidian); margin-bottom: 0.5rem; font-size: 0.9375rem;">Additional Guests (Optional)</label>
                                    <input
                                        type="number"
                                        wire:model.live="additional_guests"
                                        min="0"
                                        max="9"
                                        style="width: 100%; padding: 0.75rem; border: 1px solid var(--color-border); background: white; font-size: 0.9375rem; font-family: inherit;"
                                    />
                                </div>

                                @if ($additional_guests > 0)
                                    <div>
                                        <label style="display: block; font-weight: 600; color: var(--color-obsidian); margin-bottom: 0.75rem; font-size: 0.9375rem;">Names of Additional Guests</label>
                                        @foreach (range(0, $additional_guests - 1) as $index)
                                            <input
                                                type="text"
                                                wire:model="additional_guest_names.{{ $index }}"
                                                placeholder="Guest {{ $index + 1 }}"
                                                style="width: 100%; padding: 0.75rem; border: 1px solid var(--color-border); background: white; font-size: 0.9375rem; font-family: inherit; margin-bottom: 0.5rem;"
                                            />
                                        @endforeach
                                    </div>
                                @endif

                                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                                    <button type="button" wire:click="previousStep" class="btn-outline-gold" style="padding: 0.75rem;">Back</button>
                                    <button type="submit" class="btn-gold" style="padding: 0.75rem;">
                                        <span wire:loading.remove>Next</span>
                                        <span wire:loading>Loading...</span>
                                    </button>
                                </div>
                            </form>
                        @else
                            <button
                                type="button"
                                wire:click="nextStep"
                                class="btn-gold w-full"
                                style="padding: 0.75rem;"
                            >
                                Continue
                            </button>
                        @endif
                    </div>
                @endif

                {{-- Step 4: Message --}}
                @if ($step === 'message')
                    <div>
                        <button type="button" wire:click="previousStep" style="background: none; border: none; color: var(--color-gold); cursor: pointer; font-weight: 600; padding: 0; margin-bottom: 1.5rem;">← Back</button>
                        <h2 style="font-family: var(--font-serif); font-size: 1.5rem; color: var(--color-obsidian); margin-bottom: 0.5rem;">Anything to Add?</h2>
                        <p style="color: var(--color-muted); margin-bottom: 2rem;">Your message is optional but appreciated!</p>

                        <form wire:submit.prevent="nextStep" class="space-y-5">
                            <div>
                                <label style="display: block; font-weight: 600; color: var(--color-obsidian); margin-bottom: 0.5rem; font-size: 0.9375rem;">Message</label>
                                <textarea
                                    wire:model="message"
                                    placeholder="Share your thoughts, dietary restrictions, or well-wishes..."
                                    rows="5"
                                    style="width: 100%; padding: 0.75rem; border: 1px solid var(--color-border); background: white; font-size: 0.9375rem; font-family: inherit; resize: vertical;"
                                ></textarea>
                                @error('message') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                                <button
                                    type="button"
                                    wire:click="previousStep"
                                    class="btn-outline-gold"
                                    style="padding: 0.75rem;"
                                >
                                    Back
                                </button>
                                <button
                                    type="submit"
                                    wire:loading.attr="disabled"
                                    class="btn-gold"
                                    style="padding: 0.75rem;"
                                >
                                    <span wire:loading.remove>Submit RSVP</span>
                                    <span wire:loading>Submitting...</span>
                                </button>
                            </div>
                        </form>
                    </div>
                @endif

                {{-- Step 5: Confirmation Code --}}
                @if ($step === 'confirm')
                    <div>
                        <h2 style="font-family: var(--font-serif); font-size: 1.5rem; color: var(--color-obsidian); margin-bottom: 0.5rem;">Confirm Your Changes</h2>
                        <p style="color: var(--color-muted); margin-bottom: 2rem;">A 6-digit code has been sent to {{ $email }}.</p>

                        <form wire:submit.prevent="verifyConfirmationCode" class="space-y-5">
                            <div>
                                <label style="display: block; font-weight: 600; color: var(--color-obsidian); margin-bottom: 0.5rem; font-size: 0.9375rem;">Confirmation Code</label>
                                <input
                                    type="text"
                                    wire:model="confirmationCode"
                                    placeholder="000000"
                                    maxlength="6"
                                    style="width: 100%; padding: 0.75rem; border: 1px solid var(--color-border); background: white; font-size: 0.9375rem; font-family: monospace; text-align: center; letter-spacing: 0.1em; font-family: inherit;"
                                />
                                @error('confirmationCode') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                                <p style="color: var(--color-muted); font-size: 0.75rem; margin-top: 0.5rem;">
                                    Code expires in 30 minutes.
                                </p>
                            </div>

                            <button
                                type="submit"
                                wire:loading.attr="disabled"
                                class="btn-gold w-full"
                                style="min-height: 2.75rem;"
                            >
                                <span wire:loading.remove>Confirm & Save</span>
                                <span wire:loading>Verifying...</span>
                            </button>
                        </form>
                    </div>
                @endif

                {{-- Success Page --}}
                @if ($step === 'success')
                    <div style="text-align: center;">
                        <p style="font-size: 2.5rem; margin: 0 0 1rem;">✓</p>
                        <h2 style="font-family: var(--font-serif); font-size: 1.75rem; color: var(--color-obsidian); margin-bottom: 1rem;">
                            Thank You!
                        </h2>

                        <p style="color: var(--color-muted); margin-bottom: 2rem;">
                            Your RSVP confirmed. Check your email for details.
                        </p>

                        @if ($existingRsvp->attending && $qrCode)
                            <div style="background: var(--color-ivory); border: 2px dashed var(--color-border); padding: 2rem; margin: 2rem 0; text-align: center;">
                                <p style="font-size: 0.875rem; color: var(--color-muted); margin: 0 0 1rem; text-transform: uppercase; letter-spacing: 0.1em; font-weight: 600;">Your Check-in QR Code</p>
                                <div style="background: white; padding: 1rem; display: inline-block; border-radius: 4px; box-shadow: 0 2px 4px rgba(0,0,0,0.08);">
                                    {!! $qrCode !!}
                                </div>
                                <p style="font-size: 0.75rem; color: var(--color-muted); margin-top: 1rem;">Scan at the venue for quick check-in</p>
                                <a href="{{ route('qr.download', $existingRsvp->qr_token) }}" style="display: inline-block; background: var(--color-gold); color: var(--color-obsidian); padding: 0.75rem 1.5rem; text-decoration: none; font-weight: 600; margin-top: 1rem; font-size: 0.875rem; text-transform: uppercase; letter-spacing: 0.05em; border: none; cursor: pointer;">
                                    📥 Download QR Code
                                </a>
                            </div>
                        @endif

                        <div style="background: var(--color-ivory); border: 1px solid var(--color-border); padding: 1.5rem; margin: 1.5rem 0; text-align: left;">
                            <div style="display: flex; justify-content: space-between; padding: 0.5rem 0;">
                                <span style="color: #6b6b6b;">Name</span>
                                <span style="font-weight: 500;">{{ $existingRsvp->full_name }}</span>
                            </div>
                            <div style="display: flex; justify-content: space-between; padding: 0.5rem 0;">
                                <span style="color: #6b6b6b;">Attending</span>
                                <span style="font-weight: 500; color: {{ $existingRsvp->attending ? '#10b981' : '#999' }};">{{ $existingRsvp->attending ? '✓ Yes' : '✗ Regrets' }}</span>
                            </div>
                            @if ($existingRsvp->attending)
                                <div style="display: flex; justify-content: space-between; padding: 0.5rem 0;">
                                    <span style="color: #6b6b6b;">Party Size</span>
                                    <span style="font-weight: 500;">{{ $existingRsvp->getTotalPartySize() }} people</span>
                                </div>
                            @endif
                        </div>

                        <div style="margin-top: 2rem; padding-top: 2rem; border-top: 1px solid var(--color-border);">
                            <a href="/" class="btn-outline-gold">Return Home</a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>
</div>