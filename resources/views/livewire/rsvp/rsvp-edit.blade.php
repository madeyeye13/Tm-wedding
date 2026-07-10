<div>
    {{-- Hero Section --}}
    <section class="py-20 md:py-24 bg-white border-b border-border">
        <div class="container-tight px-gutter text-center">
            <p class="section-eyebrow mb-3">Update Your Response</p>
            <h1 style="font-family: var(--font-serif); font-size: clamp(2rem, 5vw, 3rem); color: var(--color-obsidian); margin-bottom: 1rem;">
                Edit Your RSVP
            </h1>
            <p style="color: var(--color-muted); font-size: 0.9375rem; line-height: 1.8; max-width: 500px; margin-left: auto; margin-right: auto;">
                Update any information before the wedding. Changes are secure and confirmed via email.
            </p>
        </div>
    </section>

    {{-- Form Container --}}
    <section class="section-gutter bg-ivory">
        <div class="container-tight">
            {{-- Form Card --}}
            <div style="max-width: 500px; margin: 0 auto; background: white; border: 1px solid var(--color-border); padding: 2.5rem;">

                {{-- Edit Step --}}
                @if ($step === 'edit')
                    <div>
                        <h2 style="font-family: var(--font-serif); font-size: 1.5rem; color: var(--color-obsidian); margin-bottom: 0.5rem;">
                            Your Information
                        </h2>
                        <p style="color: var(--color-muted); margin-bottom: 2rem;">
                            Update any details below. All changes require email verification.
                        </p>

                        <form wire:submit.prevent="submitChanges" class="space-y-5">
                            {{-- Full Name --}}
                            <div>
                                <label class="form-label">Full Name</label>
                                <input
                                    type="text"
                                    wire:model="full_name"
                                    class="form-input"
                                >
                                @error('full_name') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            {{-- Phone --}}
                            <div>
                                <label class="form-label">Phone Number</label>
                                <input
                                    type="tel"
                                    wire:model="phone"
                                    class="form-input"
                                >
                                @error('phone') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            {{-- Relationship --}}
                            <div>
                                <label class="form-label">Relationship to the Couple</label>
                                <select wire:model="relationship" class="form-input">
                                    <option value="family">Family</option>
                                    <option value="friend-of-groom">Friend of Groom</option>
                                    <option value="friend-of-bride">Friend of Bride</option>
                                    <option value="colleague">Colleague</option>
                                    <option value="other">Other</option>
                                </select>
                                @error('relationship') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            {{-- Attendance --}}
                            <div style="margin-top: 2rem; padding-top: 2rem; border-top: 1px solid var(--color-border);">
                                <h3 style="font-size: 1.125rem; color: var(--color-obsidian); margin-bottom: 1rem;">Will You Attend?</h3>
                                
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
                                                <p style="font-weight: 600; color: var(--color-obsidian); margin: 0;">✗ Unable to attend</p>
                                            </div>
                                        </div>
                                    </label>
                                </div>

                                @if ($attending)
                                    <div style="margin-top: 1.5rem;">
                                        <h4 style="font-size: 1rem; color: var(--color-obsidian); margin-bottom: 1rem;">Additional Guests</h4>
                                        
                                        <div>
                                            <label class="form-label">Number of Additional Guests</label>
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
                            </div>

                            {{-- Message --}}
                            <div style="margin-top: 2rem; padding-top: 2rem; border-top: 1px solid var(--color-border);">
                                <h3 style="font-size: 1.125rem; color: var(--color-obsidian); margin-bottom: 1rem;">Message</h3>
                                <textarea
                                    wire:model="message"
                                    placeholder="Share your thoughts or any special requests..."
                                    class="form-input"
                                    rows="5"
                                    style="resize: vertical; min-height: 120px;"
                                ></textarea>
                                @error('message') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            {{-- Submit Button --}}
                            <button
                                type="submit"
                                wire:loading.attr="disabled"
                                class="btn-gold w-full"
                                style="margin-top: 2rem; min-height: 2.75rem;"
                            >
                                <span wire:loading.remove>Submit Changes</span>
                                <span wire:loading>Processing...</span>
                            </button>
                        </form>
                    </div>
                @endif

                {{-- Confirmation Code Step --}}
                @if ($step === 'confirm')
                    <div>
                        <h2 style="font-family: var(--font-serif); font-size: 1.5rem; color: var(--color-obsidian); margin-bottom: 0.5rem;">
                            Verify Your Email
                        </h2>
                        <p style="color: var(--color-muted); margin-bottom: 2rem;">
                            A 6-digit confirmation code has been sent to <strong>{{ $rsvp->email }}</strong>. Please enter it below to confirm your changes.
                        </p>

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
                                    autofocus
                                >
                                @error('confirmationCode') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            <p style="color: var(--color-muted); font-size: 0.875rem; text-align: center;">
                                Code expires in 30 minutes. Check spam folder if you don't see the email.
                            </p>

                            <button
                                type="submit"
                                wire:loading.attr="disabled"
                                class="btn-gold w-full"
                                style="min-height: 2.75rem;"
                            >
                                <span wire:loading.remove>Confirm & Save Changes</span>
                                <span wire:loading>Verifying...</span>
                            </button>
                        </form>

                        <button
                            type="button"
                            wire:click="$set('step', 'edit')"
                            class="btn-outline-gold w-full"
                            style="margin-top: 1rem; padding: 0.75rem;"
                        >
                            Back to Edit
                        </button>
                    </div>
                @endif

                {{-- Success Step --}}
                @if ($step === 'success')
                    <div style="text-align: center;">
                        <p style="font-size: 2.5rem; margin: 0 0 1rem;">✓</p>
                        <h2 style="font-family: var(--font-serif); font-size: 1.75rem; color: var(--color-obsidian); margin-bottom: 1rem;">
                            Changes Saved!
                        </h2>
                        <p style="color: var(--color-muted); margin-bottom: 2rem;">
                            Your RSVP has been updated successfully. A confirmation email has been sent to <strong>{{ $rsvp->email }}</strong>.
                        </p>

                        {{-- Updated Summary --}}
                        <div style="background: var(--color-ivory); border: 1px solid var(--color-border); padding: 1.5rem; margin: 1.5rem 0; text-align: left;">
                            <p style="color: var(--color-muted); font-size: 0.8125rem; text-transform: uppercase; letter-spacing: 0.1em; margin: 0 0 1rem;">Updated Response</p>
                            
                            <div style="display: flex; justify-content: space-between; padding: 0.5rem 0; border-bottom: 1px solid var(--color-border);">
                                <span style="color: #6b6b6b;">Name</span>
                                <span style="color: var(--color-obsidian); font-weight: 500;">{{ $rsvp->full_name }}</span>
                            </div>

                            <div style="display: flex; justify-content: space-between; padding: 0.5rem 0; border-bottom: 1px solid var(--color-border);">
                                <span style="color: #6b6b6b;">Attending</span>
                                <span style="color: {{ $rsvp->attending ? '#10b981' : '#999' }}; font-weight: 500;">
                                    {{ $rsvp->attending ? '✓ Yes' : '✗ Regrets' }}
                                </span>
                            </div>

                            @if ($rsvp->attending)
                                <div style="display: flex; justify-content: space-between; padding: 0.5rem 0;">
                                    <span style="color: #6b6b6b;">Party Size</span>
                                    <span style="color: var(--color-obsidian); font-weight: 500;">{{ $rsvp->getTotalPartySize() }} people</span>
                                </div>
                            @endif
                        </div>

                        {{-- New QR if attending changed to yes --}}
                        @if ($rsvp->attending && $rsvp->qr_token)
                            <div style="background: white; border: 2px solid var(--color-border); padding: 1.5rem; margin: 1.5rem 0;">
                                <p style="color: var(--color-muted); font-size: 0.8125rem; margin-bottom: 1rem;">Your Updated Check-in Code</p>
                                <div style="text-align: center;">
                                    {!! QrCode::size(180)->generate(route('checkin.validate', $rsvp->qr_token)) !!}
                                </div>
                                <p style="color: #6b6b6b; font-size: 0.875rem; margin-top: 1rem;">
                                    Your new QR code has been sent to your email.
                                </p>
                            </div>
                        @endif

                        {{-- Action Links --}}
                        <div style="margin-top: 2rem; padding-top: 2rem; border-top: 1px solid var(--color-border);">
                            <a href="/" class="btn-outline-gold" style="display: inline-block;">
                                Return Home
                            </a>
                        </div>
                    </div>
                @endif

            </div>
        </div>
    </section>
</div>