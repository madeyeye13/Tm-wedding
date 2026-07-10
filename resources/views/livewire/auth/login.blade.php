<div
    x-data="{ toast: { show: false, type: 'success', message: '' } }"
    x-on:toast.window="
        toast = { show: true, type: $event.detail.type, message: $event.detail.message };
        setTimeout(() => toast.show = false, 4000);
    "
    class="min-h-screen flex"
>
    {{-- Toast Notification --}}
    <div
        x-show="toast.show"
        x-transition
        x-cloak
        :class="toast.type === 'success' ? 'bg-green-50 border-green-200 text-green-800' : 'bg-red-50 border-red-200 text-red-800'"
        class="fixed top-6 right-6 z-50 px-6 py-4 border rounded-none max-w-sm"
    >
        <p class="text-sm" x-text="toast.message"></p>
    </div>

    {{-- Left Side: Image Panel (Desktop Only) --}}
    <div class="hidden lg:flex lg:w-1/2 xl:w-3/5 relative flex-col items-center justify-center bg-charcoal"
         style="background-image: url('{{ \App\Models\Setting::current()->heroImage?->path ? asset('storage/' . \App\Models\Setting::current()->heroImage->path) : asset('images/hero-default.jpg') }}'); background-size: cover; background-position: center;">
        <div style="position: absolute; inset: 0; background: linear-gradient(135deg, rgba(0,0,0,0.75) 0%, rgba(0,0,0,0.65) 100%); z-index: 1;"></div>
        
        <div style="position: relative; z-index: 2; text-align: center; padding: 3rem; max-width: 500px;">
            <p style="font-family: var(--font-sans); font-size: 0.75rem; letter-spacing: 0.2em; text-transform: uppercase; color: rgba(255,255,255,0.5); margin-bottom: 1.5rem;">
                Admin Portal
            </p>
            <h1 style="font-family: var(--font-serif); font-size: clamp(2.5rem, 5vw, 4rem); font-weight: 400; color: #fff; line-height: 1.1; margin: 0;">
                {{ explode(' ', \App\Models\Setting::current()->bride_full_name)[0] }}
                <span style="color: var(--color-gold); font-style: italic;">&</span>
                {{ explode(' ', \App\Models\Setting::current()->groom_full_name)[0] }}
            </h1>
            <p style="font-family: var(--font-sans); color: rgba(255,255,255,0.5); font-size: 0.8125rem; letter-spacing: 0.15em; text-transform: uppercase; margin-top: 1rem;">
                {{ \App\Models\Setting::current()->wedding_date->format('F j, Y') }}
            </p>
            <div style="width: 40px; height: 1px; background: rgba(201,168,76,0.4); margin: 2rem auto; opacity: 0.6;"></div>
            <p style="color: rgba(255,255,255,0.35); font-size: 0.8125rem;">
                {{ \App\Models\Setting::current()->hashtag ?? '#TochiAndManna2026' }}
            </p>
        </div>
    </div>

    {{-- Right Side: Login Form --}}
    <div class="flex-1 flex items-center justify-center p-8 lg:p-12 bg-ivory min-h-screen">
        <div class="w-full max-w-md">
            {{-- Mobile Logo Only --}}
            <div class="lg:hidden text-center mb-10">
                <p style="font-family: var(--font-serif); font-size: 1.5rem; color: var(--color-obsidian); margin: 0;">
                    {{ explode(' ', \App\Models\Setting::current()->bride_full_name)[0] }} & {{ explode(' ', \App\Models\Setting::current()->groom_full_name)[0] }}
                </p>
                <p style="color: var(--color-muted); font-size: 0.75rem; letter-spacing: 0.15em; margin-top: 0.5rem;">Admin Portal</p>
            </div>

            <p style="font-family: var(--font-sans); font-size: 0.75rem; letter-spacing: 0.15em; text-transform: uppercase; color: var(--color-gold); margin-bottom: 0.5rem;">
                Admin Portal
            </p>
            <h2 style="font-family: var(--font-serif); font-size: 1.75rem; font-weight: 400; color: var(--color-obsidian); margin: 0 0 2rem;">
                Sign In
            </h2>

            <form wire:submit.prevent="login" class="space-y-5">
                {{-- Email --}}
                <div>
                    <label class="form-label">Email Address</label>
                    <input
                        type="email"
                        wire:model="email"
                        placeholder="●●●●●●●●●●●●"
                        class="form-input"
                        autocomplete="email"
                    >
                    @error('email') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Password --}}
                <div>
                    <label class="form-label">Password</label>
                    <div class="relative">
                        <input
                            :type="showPassword ? 'text' : 'password'"
                            wire:model="password"
                            placeholder="●●●●●●●●●●●●"
                            class="form-input"
                            autocomplete="current-password"
                            x-data
                        >
                        <button
                            type="button"
                            @click="@this.call('togglePasswordVisibility')"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-muted hover:text-obsidian transition-colors"
                            style="padding: 0.25rem;"
                        >
                            <svg x-show="!showPassword" class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z"/>
                            </svg>
                            <svg x-show="showPassword" class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 7c2.76 0 5 2.24 5 5 0 .65-.13 1.26-.36 1.83l2.92 2.92c1.51-1.26 2.7-2.89 3.43-4.75-1.73-4.39-6-7.5-11-7.5-1.4 0-2.74.25-3.98.7l2.16 2.16C10.74 7.13 11.35 7 12 7zM2 4.27l2.28 2.28.46.46A11.804 11.804 0 001 12c1.73 4.39 6 7.5 11 7.5 1.55 0 3.03-.3 4.38-.84l.42.42L19.73 22 21 20.73 3.27 3 2 4.27zM7.53 9.8l1.55 1.55c-.05.21-.08.43-.08.65 0 1.66 1.34 3 3 3 .22 0 .44-.03.65-.08l1.55 1.55c-.67.33-1.41.53-2.2.53-2.76 0-5-2.24-5-5 0-.79.2-1.53.53-2.2zM11.84 9.02l3.15 3.15.02-.16c0-1.66-1.34-3-3-3l-.17.01z"/>
                            </svg>
                        </button>
                    </div>
                    @error('password') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Remember Me --}}
                <div class="flex items-center">
                    <input
                        type="checkbox"
                        wire:model="remember"
                        id="remember"
                        class="w-4 h-4 border-border bg-white cursor-pointer"
                    >
                    <label for="remember" class="ml-2.5 text-sm text-muted cursor-pointer">
                        Remember me
                    </label>
                </div>

                {{-- Error Message --}}
                @if ($errorMessage)
                    <div style="border: 1px solid #fee2e2; background: #fef2f2; padding: 0.75rem 1rem; border-radius: 0;">
                        <p class="text-red-600 text-sm">{{ $errorMessage }}</p>
                    </div>
                @endif

                {{-- Sign In Button --}}
                <button
                    type="submit"
                    wire:loading.attr="disabled"
                    class="btn-gold w-full justify-center"
                    style="min-height: 2.75rem;"
                >
                    <span wire:loading.remove>Sign In</span>
                    <span wire:loading>Signing in...</span>
                </button>
            </form>

            <p style="text-align: center; color: var(--color-muted); font-size: 0.8125rem; margin-top: 2rem;">
                Only admin and authorized staff can access this portal.
            </p>
        </div>
    </div>
</div>