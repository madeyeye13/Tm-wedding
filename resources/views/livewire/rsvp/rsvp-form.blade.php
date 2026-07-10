<div>
    {{-- Hero Section --}}
    <section class="py-20 md:py-24 bg-white border-b border-border">
        <div class="container-tight px-gutter text-center">
            <p class="section-eyebrow mb-3">We'd Love to Have You</p>
            <h1 style="font-family: var(--font-serif); font-size: clamp(2rem, 5vw, 3rem); color: var(--color-obsidian); margin-bottom: 1rem;">
                RSVP for Our Wedding
            </h1>
            <p style="color: var(--color-muted); font-size: 0.9375rem; line-height: 1.8; max-width: 500px; margin-left: auto; margin-right: auto;">
                Please let us know if you'll be celebrating with us. You can update your response anytime.
            </p>
        </div>
    </section>

    {{-- Form Container --}}
    <section class="section-gutter bg-ivory">
        <div class="container-tight">
            {{-- Form Card --}}
            <div style="max-width: 500px; margin: 0 auto; background: white; border: 1px solid var(--color-border); padding: 2.5rem;">

                {{-- Step 1: Email --}}
                @if ($step === 'email')
                    <div>
                        <h2 style="font-family: var(--font-serif); font-size: 1.5rem; color: var(--color-obsidian); margin-bottom: 0.5rem;">Let's Start</h2>
                        <p style="color: var(--color-muted); margin-bottom: 2rem;">We'll look up your information or create a new RSVP.</p>

                        <form wire:submit.prevent="checkEmail" class="space-y-5">
                            <div>
                                <label class="form-label">Email Address</label>
                                <input
                                    type="email"
                                    wire:model="email"
                                    placeholder="your@email.com"
                                    class="form-input"
                                    autofocus
                                >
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

                        @if ($existingRsvp)
                            <div style="background: #fef3c7; border: 1px solid #fcd34d; padding: 1rem; margin-top: 1.5rem; text-align: center;">
                                <p style="color: #92400e; font-size: 0.875rem; margin: 0;">
                                    ✓ Found your RSVP. Let's update it!
                                </p>
                            </div>
                        @endif
                    </div>
                @endif

                {{-- Step 2: Details --}}
                @if ($step === 'details')
                    <div>
                        <h2 style="font-family: var(--font-serif); font-size: 1.5rem; color: var(--color-obsidian); margin-bottom: 0.5rem;">Your Details</h2>
                        <p style="color: var(--color-muted); margin-bottom: 2rem;">Help us know how to reach you.</p>

                        <form wire:submit.prevent="nextStep" class="space-y-5">
                            <div>
                                <label class="form-label">Full Name *</label>
                                <input
                                    type="text"
                                    wire:model="full_name"
                                    placeholder="John Doe"
                                    class="form-input"
                                >
                                @error('full_name') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="form-label">Phone Number</label>
                                <input
                                    type="tel"
                                    wire:model="phone"
                                    placeholder="+234 800 123 4567"
                                    class="form-input"
                                >
                                @error('phone') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="form-label">Your Relationship to the Couple *</label>
                                <select wire:model="relationship" class="form-input">
                                    <option value="">Select...</option>
                                    <option value="family">Family</option>
                                    <option value="friend-of-groom">Friend of Groom</option>
                                    <option value="friend-of-bride">Friend of Bride</option>
                                    <option value="colleague">Colleague</option>
                                    <option value="other">Other</option>
                                </select>
                                @error('relationship') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-top: 2rem;">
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
                                    <span wire:loading.remove>Continue</span>
                                    <span wire:loading>Processing...</span>
                                </button>
                            </div>
                        </form>
                    </div>
                @endif

                {{-- Step 3: Attendance --}}
                @if ($step === 'attendance')
                    <div>
                        <h2 style="font-family: var(--font-serif); font-size: 1.5rem; color: var(--color-obsidian); margin-bottom: 0.5rem;">Will You Attend?</h2>
                        <p style="color: var(--color-muted); margin-bottom: 2rem;">Let us know if you'll be joining us.</p>

                        <div class="space-y-4">
                            <label style="display: block; border: 2px solid {{ $attending ? 'var(--color-gold)' : 'var(--color-border)' }}; padding: 1.5rem; cursor: pointer; transition: all 0.2s;">
                                <div style="display: flex; gap: 1rem; align-items: flex-start;">
                                    <input
                                        type="radio"
                                        wire:model.live="attending"
                                        :value="true"
                                        style="margin-top: 0.25rem;"
                                    >
                                    <div>
                                        <p style="font-weight: 600; color: var(--color-obsidian); margin: 0;">✓ Yes, I'll be there!</p>
                                        <p style="color: var(--color-muted); font-size: 0.875rem; margin-top: 0.25rem;">I'm excited to celebrate with you.</p>
                                    </div>
                                </div>
                            </label>

                            <label style="display: block; border: 2px solid {{ !$attending ? 'var(--color-gold)' : 'var(--color-border)' }}; padding: 1.5rem; cursor: pointer; transition: all 0.2s;">
                                <div style="display: flex; gap: 1rem; align-items: flex-start;">
                                    <input
                                        type="radio"
                                        wire:model.live="attending"
                                        :value="false"
                                        style="margin-top: 0.25rem;"
                                    >
                                    <div>
                                        <p style="font-weight: 600; color: var(--color-obsidian); margin: 0;">✗ I'll be unable to attend</p>
                                        <p style="color: var(--color-muted); font-size: 0.875rem; margin-top: 0.25rem;">We'll miss you, but we understand.</p>
                                    </div>
                                </div>
                            </label>
                        </div>

                        @if ($attending)
                            <div style="margin-top: 2rem; padding-top: 2rem; border-top: 1px solid var(--color-border);">
                                <h3 style="font-size: 1.125rem; color: var(--color-obsidian); margin-bottom: 1rem;">Additional Guests</h3>
                                
                                <div>
                                    <label class="form-label">How many guests will you bring?</label>
                                    <input
                                        type="number"
                                        wire:model.live="additional_guests"
                                        min="0"
                                        max="9"
                                        class="form-input"
                                    >
                                    <p style="color: var(--color-muted); font-size: 0.8125rem; margin-top: 0.5rem;">You + {{ $additional_guests }} guest(s) = {{ 1 + $additional_guests }} total</p>
                                </div>

                                @if ($additional_guests > 0)
                                    <div style="margin-top: 1.5rem;">
                                        <label class="form-label">Guest Names</label>
                                        <div class="space-y-2">
                                            @for ($i = 0; $i < $additional_guests; $i++)
                                                <input
                                                    type="text"
                                                    wire:model="additional_guest_names.{{ $i }}"
                                                    placeholder="Guest {{ $i + 1 }} name"
                                                    class="form-input"
                                                >
                                            @endfor
                                        </div>
                                    </div>
                                @endif
                            </div>
                        @endif

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-top: 2rem;">
                            <button
                                type="button"
                                wire:click="previousStep"
                                class="btn-outline-gold"
                                style="padding: 0.75rem;"
                            >
                                Back
                            </button>
                            <button
                                type="button"
                                wire:click="nextStep"
                                class="btn-gold"
                                style="padding: 0.75rem;"
                            >
                                Continue
                            </button>
                        </div>
                    </div>
                @endif

                {{-- Step 4: Message --}}
                @if ($step === 'message')
                    <div>
                        <h2 style="font-family: var(--font-serif); font-size: 1.5rem; color: var(--color-obsidian); margin-bottom: 0.5rem;">Share a Message</h2>
                        <p style="color: var(--color-muted); margin-bottom: 2rem;">Optional: Leave us a note or well-wishes.</p>

                        <form wire:submit.prevent="nextStep" class="space-y-5">
                            <div>
                                <textarea
                                    wire:model="message"
                                    placeholder="Share your thoughts, wishes, or let us know of any dietary restrictions..."
                                    class="form-input"
                                    rows="6"
                                    style="resize: vertical; min-height: 150px;"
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
                                <label class="form-label">Confirmation Code</label>
                                <input
                                    type="text"
                                    wire:model="confirmationCode"
                                    placeholder="000000"
                                    maxlength="6"
                                    class="form-input"
                                    style="text-align: center; font-size: 1.5rem; letter-spacing: 0.2em; font-family: monospace;"
                                >
                                @error('confirmationCode') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            <p style="color: var(--color-muted); font-size: 0.875rem; text-align: center;">
                                Code expires in 30 minutes.
                            </p>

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
                            Your RSVP confirmed. Check your email for details and your check-in QR code.
                        </p>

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