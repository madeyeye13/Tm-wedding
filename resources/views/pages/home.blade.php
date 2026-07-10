@extends('layouts.frontend')

@section('content')
@php $settings = \App\Models\Setting::current(); @endphp

{{-- Hero Section - Differentiated --}}
<section class="hero-section relative" style="background-image: url('{{ $settings->heroImage?->path ? asset('storage/' . $settings->heroImage->path) : asset('images/hero-default.jpg') }}'); background-size: cover; background-position: center;">
    <div class="hero-overlay"></div>
    
    {{-- Subtle decorative background pattern --}}
    <div style="position: absolute; inset: 0; z-index: 1; opacity: 0.05;">
        <svg width="100%" height="100%" xmlns="http://www.w3.org/2000/svg">
            <defs>
                <pattern id="pattern" x="0" y="0" width="100" height="100" patternUnits="userSpaceOnUse">
                    <path d="M0,50 Q25,25 50,50 T100,50" fill="none" stroke="white" stroke-width="0.5"/>
                    <path d="M0,50 Q25,75 50,50 T100,50" fill="none" stroke="white" stroke-width="0.5"/>
                </pattern>
            </defs>
            <rect width="100%" height="100%" fill="url(#pattern)"/>
        </svg>
    </div>

    <div class="hero-content relative z-10">
        {{-- Top accent line --}}
        <div style="width: 60px; height: 1px; background: var(--color-gold); margin: 0 auto 2rem; opacity: 0.6;"></div>

        <p class="section-eyebrow mb-3" style="color: var(--color-gold-light); font-weight: 400;">A Celebration of Love</p>
        
        <h1 style="font-size: clamp(2.5rem, 8vw, 4.5rem); color: #fff; line-height: 1.2; margin-bottom: 1rem; font-weight: 400;">
            {{ explode(' ', $settings->bride_full_name)[0] }}
            <span style="font-style: italic; color: var(--color-gold);">&</span>
            {{ explode(' ', $settings->groom_full_name)[0] }}
        </h1>

        {{-- Date with elegant styling --}}
        <div style="margin: 2rem 0; display: flex; align-items: center; justify-content: center; gap: 1rem;">
            <div style="width: 30px; height: 1px; background: var(--color-gold); opacity: 0.4;"></div>
            <p style="font-family: var(--font-sans); color: rgba(255,255,255,0.8); font-size: 0.875rem; letter-spacing: 0.2em; text-transform: uppercase; margin: 0;">
                {{ $settings->wedding_date->format('F j, Y') }}
            </p>
            <div style="width: 30px; height: 1px; background: var(--color-gold); opacity: 0.4;"></div>
        </div>

        <p style="color: rgba(255,255,255,0.7); font-size: 0.9375rem; letter-spacing: 0.15em; margin-bottom: 2rem;">
            Enugu, Nigeria
        </p>

        <p style="color: var(--color-gold); font-size: 0.8125rem; letter-spacing: 0.2em; text-transform: uppercase; margin-bottom: 2rem; font-weight: 500;">
            {{ $settings->hashtag ?? '#TochiAndManna2026' }}
        </p>

        {{-- Bottom accent line --}}
        <div style="width: 60px; height: 1px; background: var(--color-gold); margin: 0 auto 2rem; opacity: 0.6;"></div>

        <a href="/rsvp" class="btn-gold" style="display: inline-block;">RSVP Now</a>
    </div>
</section>

{{-- Find Hotels Section --}}
<section class="py-16 md:py-20 text-center bg-charcoal text-white border-b border-border">
    <div class="container-tight px-gutter">
        <p class="section-eyebrow mb-3" style="color: var(--color-gold);">Plan Your Stay</p>
        <h2 class="mb-4" style="color: #fff;">Find Hotels Nearby</h2>
        <p style="color: rgba(255,255,255,0.7); font-size: 0.9375rem; margin-bottom: 2.5rem; line-height: 1.8; max-width: 500px; margin-left: auto; margin-right: auto;">
            Discover comfortable accommodations near our wedding venue in Enugu.
        </p>
        <a href="https://www.google.com/maps/search/hotels+near+Cathedral+Church+of+Good+Shepherd+Enugu" target="_blank" rel="noopener noreferrer" class="btn-gold">Explore Hotels</a>
    </div>
</section>

{{-- Leave A Wish Section --}}
<section class="py-16 md:py-20 text-center bg-ivory border-b border-border">
    <div class="container-tight px-gutter">
        <p class="section-eyebrow mb-3">Share Your Love</p>
        <h2 class="mb-4" style="color: var(--color-obsidian);">Leave a Wish</h2>
        <p style="color: var(--color-muted); font-size: 0.9375rem; margin-bottom: 2.5rem; line-height: 1.8; max-width: 500px; margin-left: auto; margin-right: auto;">
            Your words mean the world to us. Share a message, blessing, or cherished memory.
        </p>
        <a href="/wishes" class="btn-outline-gold">Write a Wish</a>
    </div>
</section>

{{-- About Section --}}
<section class="section-gutter bg-white">
    <div class="container-tight">
        <div class="text-center mb-12">
            <p class="section-eyebrow mb-3">Our Journey</p>
            <h2 style="color: var(--color-obsidian);">A Love Story</h2>
        </div>

        <div class="max-w-2xl mx-auto">
            @if ($settings->love_story)
                <div style="color: var(--color-muted); line-height: 1.85; font-size: 0.9375rem;">
                    {!! nl2br(e($settings->love_story)) !!}
                </div>
            @else
                <p style="color: var(--color-muted); text-align: center; font-style: italic;">
                    Our love story is being written. Check back soon!
                </p>
            @endif
        </div>
    </div>
</section>

{{-- Families Section --}}
<section class="section-gutter bg-ivory border-t border-border">
    <div class="container-tight">
        <div class="text-center mb-12">
            <p class="section-eyebrow mb-3">Families United</p>
            <h2 style="color: var(--color-obsidian);">Our Heritage</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 text-center">
            <div>
                <h3 style="font-family: var(--font-serif); color: var(--color-gold); margin-bottom: 0.75rem; font-size: 1.125rem;">
                    {{ $settings->bride_full_name }}'s Family
                </h3>
                <p style="color: var(--color-muted); font-size: 0.9375rem;">{{ $settings->bride_family_line }}</p>
            </div>
            <div>
                <h3 style="font-family: var(--font-serif); color: var(--color-gold); margin-bottom: 0.75rem; font-size: 1.125rem;">
                    {{ $settings->groom_full_name }}'s Family
                </h3>
                <p style="color: var(--color-muted); font-size: 0.9375rem;">{{ $settings->groom_family_line }}</p>
            </div>
        </div>
    </div>
</section>

{{-- Quick Links --}}
<section class="section-gutter bg-white border-t border-border">
    <div class="container-tight">
        <div class="text-center mb-12">
            <p class="section-eyebrow mb-3">Experience</p>
            <h2 style="color: var(--color-obsidian);">Explore</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <a href="/gallery" style="border: 1px solid var(--color-border); padding: 2.5rem 1.5rem; text-align: center; text-decoration: none; transition: all 0.2s; background: white;" class="hover:border-gold hover:shadow-sm">
                <p style="font-size: 2rem; margin-bottom: 1rem; line-height: 1;">📷</p>
                <h3 style="color: var(--color-obsidian); margin-bottom: 0.5rem; font-size: 1.125rem;">Gallery</h3>
                <p style="font-size: 0.875rem; color: var(--color-muted); margin: 0;">Beautiful pre-wedding moments</p>
            </a>

            <a href="/wishes" style="border: 1px solid var(--color-border); padding: 2.5rem 1.5rem; text-align: center; text-decoration: none; transition: all 0.2s; background: white;" class="hover:border-gold hover:shadow-sm">
                <p style="font-size: 2rem; margin-bottom: 1rem; line-height: 1;">💌</p>
                <h3 style="color: var(--color-obsidian); margin-bottom: 0.5rem; font-size: 1.125rem;">Wishes</h3>
                <p style="font-size: 0.875rem; color: var(--color-muted); margin: 0;">Share your blessings with us</p>
            </a>

            <a href="/gifts" style="border: 1px solid var(--color-border); padding: 2.5rem 1.5rem; text-align: center; text-decoration: none; transition: all 0.2s; background: white;" class="hover:border-gold hover:shadow-sm">
                <p style="font-size: 2rem; margin-bottom: 1rem; line-height: 1;">🎁</p>
                <h3 style="color: var(--color-obsidian); margin-bottom: 0.5rem; font-size: 1.125rem;">Gift Us</h3>
                <p style="font-size: 0.875rem; color: var(--color-muted); margin: 0;">Show us your love and support</p>
            </a>
        </div>
    </div>
</section>

@endsection