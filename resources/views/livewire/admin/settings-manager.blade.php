<div>
    {{-- Header --}}
    <div class="mb-12">
        <h1 style="font-family: var(--font-serif); font-size: 2.5rem; color: var(--color-obsidian); margin-bottom: 0.5rem;">
            Settings
        </h1>
        <p style="color: var(--color-muted); font-size: 0.9375rem;">
            Manage wedding configuration and check-in settings
        </p>
    </div>

    {{-- Check-in PIN Section --}}
    <div style="background: white; border: 1px solid var(--color-border); padding: 2rem; margin-bottom: 2rem;">
        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1.5rem;">
            <div>
                <h2 style="font-family: var(--font-serif); font-size: 1.5rem; color: var(--color-obsidian); margin: 0;">
                    Check-in PIN
                </h2>
                <p style="color: var(--color-muted); font-size: 0.9375rem; margin-top: 0.25rem;">
                    Staff enters this PIN to access the check-in scanner. Guests are prompted for this when they scan their own QR code.
                </p>
            </div>
        </div>

        {{-- Current PIN Status --}}
        @if (!$showPasswordForm)
            <div style="background: var(--color-ivory); border: 1px solid var(--color-border); padding: 1.5rem; margin-bottom: 1.5rem;">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <p style="color: var(--color-muted); font-size: 0.8125rem; text-transform: uppercase; letter-spacing: 0.1em; margin: 0;">Current Status</p>
                        @if ($checkin_password)
                            <p style="font-size: 1.25rem; color: #10b981; margin: 0.5rem 0 0;">
                                ✓ PIN Configured
                            </p>
                            <p style="color: #6b6b6b; font-size: 0.875rem; margin: 0.5rem 0 0;">
                                PIN is: {{ str_repeat('•', strlen($checkin_password)) }}
                            </p>
                        @else
                            <p style="font-size: 1.25rem; color: #f59e0b; margin: 0.5rem 0 0;">
                                ⚠ No PIN Set
                            </p>
                            <p style="color: #6b6b6b; font-size: 0.875rem; margin: 0.5rem 0 0;">
                                Set a PIN to enable check-in security
                            </p>
                        @endif
                    </div>
                    <button
                        wire:click="togglePasswordForm"
                        class="btn-gold"
                        style="padding: 0.75rem 1.5rem;"
                    >
                        {{ $checkin_password ? 'Change PIN' : 'Set PIN' }}
                    </button>
                </div>
            </div>

            {{-- Info Box --}}
            <div style="background: #f5f0e8; border-left: 4px solid var(--color-gold); padding: 1.5rem;">
                <p style="color: #6b6b6b; font-size: 0.9375rem; margin: 0;">
                    <strong>PIN Usage:</strong><br>
                    • Staff enters PIN once to unlock the scanner<br>
                    • PIN stays active for the session<br>
                    • Guests are asked for PIN when scanning their own QR code<br>
                    • PIN must be 4-10 characters
                </p>
            </div>
        @endif

        {{-- Change PIN Form --}}
        @if ($showPasswordForm)
            <form wire:submit.prevent="updateCheckinPassword" class="space-y-5">
                {{-- Success Message --}}
                @if ($passwordStatus === 'success')
                    <div style="background: #f0fdf4; border: 1px solid #86efac; padding: 1rem;">
                        <p style="color: #166534; font-size: 0.9375rem; margin: 0;">
                            ✓ PIN updated successfully!
                        </p>
                    </div>
                @endif

                {{-- New PIN --}}
                <div>
                    <label class="form-label">New PIN (4-10 characters)</label>
                    <input
                        type="password"
                        wire:model="newCheckinPassword"
                        placeholder="Enter new PIN"
                        class="form-input"
                        autofocus
                    >
                    @error('newCheckinPassword') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Confirm PIN --}}
                <div>
                    <label class="form-label">Confirm PIN</label>
                    <input
                        type="password"
                        wire:model="confirmPassword"
                        placeholder="Confirm PIN"
                        class="form-input"
                    >
                    @error('confirmPassword') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Buttons --}}
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <button
                        type="button"
                        wire:click="togglePasswordForm"
                        class="btn-outline-gold"
                        style="padding: 0.75rem;"
                    >
                        Cancel
                    </button>
                    <button
                        type="submit"
                        wire:loading.attr="disabled"
                        class="btn-gold"
                        style="padding: 0.75rem;"
                    >
                        <span wire:loading.remove>Update PIN</span>
                        <span wire:loading>Updating...</span>
                    </button>
                </div>
            </form>
        @endif
    </div>

    {{-- Gift Payment Settings --}}
    <div style="background: white; border: 1px solid var(--color-border); padding: 2rem; margin-bottom: 2rem;">
        <div style="margin-bottom: 1.5rem;">
            <h2 style="font-family: var(--font-serif); font-size: 1.5rem; color: var(--color-obsidian); margin: 0 0 0.5rem;">
                🎁 Gift Payment Methods
            </h2>
            <p style="color: var(--color-muted); font-size: 0.9375rem; margin: 0;">
                Enable or disable payment methods for guests to send gifts
            </p>
        </div>

        {{-- Paystack Payment Toggle --}}
        <div style="background: var(--color-ivory); border: 1px solid var(--color-border); padding: 1.5rem; margin-bottom: 1.5rem;">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <p style="font-weight: 500; color: var(--color-obsidian); margin: 0 0 0.5rem;">
                        💳 Paystack Card Payments
                    </p>
                    <p style="color: var(--color-muted); font-size: 0.875rem; margin: 0;">
                        Allow guests to pay with cards, bank transfers, and mobile money
                    </p>
                </div>
                <label style="display: flex; align-items: center; gap: 10px; cursor: pointer; margin-left: 20px;">
                    <input 
                        type="checkbox" 
                        wire:model.live="gift_paystack_enabled"
                        style="width: 20px; height: 20px; cursor: pointer;"
                    >
                </label>
            </div>
        </div>

        @if (!config('services.paystack.secret_key'))
        <div style="background: #fef3c7; border-left: 4px solid #f59e0b; padding: 1rem; margin-top: 1rem;">
            <p style="color: #92400e; font-size: 0.875rem; margin: 0;">
                <strong>⚠️ Paystack Not Configured</strong><br>
                Add PAYSTACK_PUBLIC_KEY and PAYSTACK_SECRET_KEY to your .env file to enable this payment method.
            </p>
        </div>
        @endif
    </div>

</div>