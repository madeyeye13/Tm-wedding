<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ isset($title) ? $title . ' — Tochi & Manna' : 'Tochi & Manna' }}</title>
    <meta name="description" content="{{ isset($description) ? $description : 'Tochi & Manna wedding celebration' }}">
    
    {{-- Favicon --}}
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">

    <x-theme-provider />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="antialiased bg-ivory text-obsidian">
    {{-- Navigation Header (White, sticky, no margin) --}}
    <nav class="sticky top-0 z-40 bg-white border-b border-border">
        <div class="max-w-7xl mx-auto px-gutter py-4 flex items-center justify-between gap-8">
            {{-- Logo & Text Left --}}
            <a href="/" class="flex-shrink-0 flex items-center gap-3">
                <img src="{{ asset('images/logo.png') }}" alt="Tochi & Manna" style="height: 40px; width: auto;">
                <span style="font-family: var(--font-serif); color: var(--color-gold); font-size: 1.125rem; letter-spacing: 0.05em; font-weight: 500;">Tochi & Manna</span>
            </a>

            {{-- Nav Center (Desktop) --}}
            <div class="hidden lg:flex items-center justify-center flex-1 gap-8">
                <a href="/" class="text-sm font-light tracking-wide {{ request()->is('/') ? 'text-gold font-medium' : 'text-obsidian' }} hover:text-gold transition-colors">Home</a>
                <a href="/our-story" class="text-sm font-light tracking-wide {{ request()->is('our-story') ? 'text-gold font-medium' : 'text-obsidian' }} hover:text-gold transition-colors">Our Story</a>
                <a href="/gallery" class="text-sm font-light tracking-wide {{ request()->is('gallery') ? 'text-gold font-medium' : 'text-obsidian' }} hover:text-gold transition-colors">Gallery</a>
                <a href="/wishes" class="text-sm font-light tracking-wide {{ request()->is('wishes') ? 'text-gold font-medium' : 'text-obsidian' }} hover:text-gold transition-colors">Wishes</a>
                <a href="/memories" class="text-sm font-light tracking-wide {{ request()->is('memories') ? 'text-gold font-medium' : 'text-obsidian' }} hover:text-gold transition-colors">Memories</a>
                <a href="/gifts" class="text-sm font-light tracking-wide {{ request()->is('gifts') ? 'text-gold font-medium' : 'text-obsidian' }} hover:text-gold transition-colors">Gift Us</a>
            </div>

            {{-- RSVP Button Right --}}
            <div class="flex-shrink-0">
                <a href="/rsvp" class="btn-gold">RSVP</a>
            </div>

            {{-- Mobile menu button --}}
            <button
                id="mobile-menu-toggle"
                class="lg:hidden p-2 text-obsidian hover:text-gold transition-colors"
                x-data
                @click="$dispatch('toggle-mobile-menu')"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>
        </div>

        {{-- Mobile Navigation --}}
        <div
            id="mobile-menu"
            class="hidden lg:hidden border-t border-border bg-white"
            x-data
            @toggle-mobile-menu.window="$el.classList.toggle('hidden')"
        >
            <div class="px-gutter py-4 space-y-2">
                <a href="/" class="block text-sm {{ request()->is('/') ? 'text-gold font-medium' : 'text-obsidian' }} hover:text-gold py-2">Home</a>
                <a href="/our-story" class="block text-sm {{ request()->is('our-story') ? 'text-gold font-medium' : 'text-obsidian' }} hover:text-gold py-2">Our Story</a>
                <a href="/gallery" class="block text-sm {{ request()->is('gallery') ? 'text-gold font-medium' : 'text-obsidian' }} hover:text-gold py-2">Gallery</a>
                <a href="/wishes" class="block text-sm {{ request()->is('wishes') ? 'text-gold font-medium' : 'text-obsidian' }} hover:text-gold py-2">Wishes</a>
                <a href="/memories" class="block text-sm {{ request()->is('memories') ? 'text-gold font-medium' : 'text-obsidian' }} hover:text-gold py-2">Memories</a>
                <a href="/gifts" class="block text-sm {{ request()->is('gifts') ? 'text-gold font-medium' : 'text-obsidian' }} hover:text-gold py-2">Gift Us</a>
                <div class="pt-4 border-t border-border">
                    <a href="/rsvp" class="btn-gold w-full text-center">RSVP</a>
                </div>
            </div>
        </div>
    </nav>

    {{-- Page Content (no padding at top) --}}
    <main>
        @hasSection('content')
            @yield('content')
        @else
            {{ $slot }}
        @endif
    </main>

    {{-- Footer (Black) --}}
    <footer class="bg-charcoal text-white/60 py-12 md:py-16">
        <div class="max-w-6xl mx-auto px-gutter">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12 mb-8">
                {{-- Couple --}}
                <div>
                    <h3 style="font-family: var(--font-serif); color: var(--color-gold); font-size: 1.125rem;" class="mb-3">
                        {{ \App\Models\Setting::current()->bride_full_name }} & {{ \App\Models\Setting::current()->groom_full_name }}
                    </h3>
                    <p class="text-sm text-white/50">
                        Celebrating our love story and the union of our families.
                    </p>
                </div>

                {{-- RSVP Contacts --}}
                <div>
                    <p style="font-size: 0.75rem; letter-spacing: 0.15em; text-transform: uppercase; color: var(--color-gold); margin-bottom: 1rem;">RSVP</p>
                    <div class="space-y-2 text-sm text-white/50">
                        @forelse (\App\Models\RsvpContact::orderBy('sort_order')->get() as $contact)
                            <p>
                                <strong>{{ $contact->name }}</strong>
                                @if ($contact->phone)
                                    <br><a href="tel:{{ $contact->phone }}" class="hover:text-gold">{{ $contact->phone }}</a>
                                @endif
                            </p>
                        @empty
                            <p>Contact details coming soon</p>
                        @endforelse
                    </div>
                </div>

                {{-- Hashtag --}}
                <div>
                    <p style="font-size: 0.75rem; letter-spacing: 0.15em; text-transform: uppercase; color: var(--color-gold); margin-bottom: 1rem;">Celebrate With Us</p>
                    <p class="text-sm text-white/50">
                        {{ \App\Models\Setting::current()->hashtag ?? '#TochiAndManna2026' }}
                    </p>
                </div>
            </div>

            <div class="border-t border-white/10 pt-6 text-center">
                <p class="text-xs text-white/40">
                    &copy; {{ date('Y') }} Tochi & Manna. All rights reserved.
                </p>
            </div>
        </div>
    </footer>

    @livewireScripts
</body>
</html>