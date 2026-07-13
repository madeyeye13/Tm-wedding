@extends('layouts.frontend')

@php
    $settings = \App\Models\Setting::first();
    $chapters = $settings?->chapters()->where('published', true)->get() ?? collect();
@endphp

@section('content')
<div>
    {{-- Hero Section --}}
    <section class="relative" style="min-height: 60vh; display: flex; align-items: center; justify-content: center; background-image: url('{{ $settings && $settings->story_photo_path ? asset('storage/' . $settings->story_photo_path) : asset('images/default-hero.jpg') }}'); background-size: cover; background-position: center;">
        <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(13, 13, 13, 0.5);"></div>
        <div style="position: relative; z-index: 10; text-align: center;">
            <p style="color: var(--color-gold-light); letter-spacing: 0.15em; font-size: 0.8125rem; text-transform: uppercase; margin-bottom: 1rem;">
                Our Journey
            </p>
            <h1 style="font-family: var(--font-serif); font-size: clamp(2.5rem, 6vw, 4.5rem); font-weight: 400; color: #fff; line-height: 1.15; margin: 0;">
                Tochi <em style="color: var(--color-gold); font-style: italic;">&</em> Manna
            </h1>
            <p style="color: rgba(255,255,255,0.6); letter-spacing: 0.15em; font-size: 0.8125rem; text-transform: uppercase; margin-top: 1rem;">
                {{ $settings?->hashtag ?? '#TochiAndManna2026' }}
            </p>
        </div>
    </section>

    @if($chapters->count() > 0)

        {{-- Story Chapters --}}
        <section style="padding: 6rem 1.5rem; background: var(--color-ivory);">
            <div style="max-width: 50rem; margin: 0 auto;">

                @foreach($chapters as $chapterIndex => $chapter)
                <div style="margin-bottom: 5rem; text-align: center;">
                    <p style="color: var(--color-gold); letter-spacing: 0.15em; font-size: 0.75rem; text-transform: uppercase; margin-bottom: 0.5rem; font-weight: 600;">
                        Chapter {{ $chapterIndex + 1 }}
                    </p>
                    <h2 style="font-family: var(--font-serif); font-size: 2rem; font-weight: 400; color: var(--color-obsidian); margin: 0 0 1.5rem;">
                        <em style="font-style: italic;">{{ $chapter->title }}</em>
                    </h2>
                    <div style="text-align: center; color: var(--color-gold); font-size: 1rem; margin: 2rem 0;">
                        ✦
                    </div>
                    <div style="color: #3a3a3a; font-size: 1rem; line-height: 1.9; white-space: pre-wrap; word-wrap: break-word;">
                        {{ $chapter->content }}
                    </div>
                </div>
                @endforeach

            </div>
        </section>

        {{-- Wedding Event Details --}}
        <section style="background: var(--color-obsidian); padding: 5rem 1.5rem;">
            <div style="max-width: 60rem; margin: 0 auto;">
                <div style="text-align: center; margin-bottom: 4rem;">
                    <p style="color: var(--color-gold-light); letter-spacing: 0.15em; font-size: 0.8125rem; text-transform: uppercase; margin-bottom: 1rem; font-weight: 600;">
                        The Celebration
                    </p>
                    <h2 style="font-family: var(--font-serif); font-size: 2.5rem; font-weight: 400; color: #fff; margin: 0; margin-bottom: 0.75rem;">
                        Wedding Details
                    </h2>
                    <p style="color: rgba(255,255,255,0.45); font-size: 0.875rem; margin: 0;">
                        Venue details visible to confirmed guests only
                    </p>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 2.5rem;">

                    {{-- Church --}}
                    <div style="border: 1px solid rgba(255,255,255,0.1); padding: 2rem;">
                        <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1.25rem;">
                            <div style="width: 40px; height: 40px; border: 1px solid rgba(201,168,76,0.4); display: flex; align-items: center; justify-content: center;">
                                <svg style="width: 20px; height: 20px; color: var(--color-gold);" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/>
                                    <polyline points="9 22 9 12 15 12 15 22" style="stroke-linecap:round;stroke-linejoin:round;stroke-width:1.5"/>
                                </svg>
                            </div>
                            <div>
                                <p style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.1em; color: var(--color-gold); margin: 0; font-weight: 600;">
                                    Church Wedding
                                </p>
                            </div>
                        </div>
                        <p style="font-family: var(--font-serif); font-size: 1.125rem; color: #fff; margin-bottom: 0.75rem;">
                            {{ $settings?->wedding_venue ?? 'Cathedral Church' }}
                        </p>
                        <div style="display: flex; flex-direction: column; gap: 0.5rem; font-size: 0.875rem; color: rgba(255,255,255,0.55);">
                            <p style="margin: 0;">🕙 {{ $settings?->wedding_time ?? '2:00 PM' }}</p>
                            <p style="margin: 0;">📍 {{ $settings?->wedding_address_full ?? 'Enugu, Nigeria' }}</p>
                            <p style="font-size: 0.75rem; margin-top: 0.75rem; padding-top: 0.75rem; border-top: 1px solid rgba(255,255,255,0.1); color: rgba(255,255,255,0.3);">
                                Full address provided to confirmed guests via RSVP
                            </p>
                        </div>
                    </div>

                    {{-- Reception --}}
                    <div style="border: 1px solid rgba(201,168,76,0.3); padding: 2rem; background: rgba(201,168,76,0.04);">
                        <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1.25rem;">
                            <div style="width: 40px; height: 40px; border: 1px solid rgba(201,168,76,0.4); display: flex; align-items: center; justify-content: center;">
                                <svg style="width: 20px; height: 20px; color: var(--color-gold);" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 15.546c-.523 0-1.046.151-1.5.454a2.704 2.704 0 01-3 0 2.704 2.704 0 00-3 0 2.704 2.704 0 01-3 0 2.704 2.704 0 00-3 0 2.704 2.704 0 01-1.5-.454M9 6l3-3m0 0l3 3m-3-3v14"/>
                                </svg>
                            </div>
                            <div>
                                <p style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.1em; color: var(--color-gold); margin: 0; font-weight: 600;">
                                    Reception
                                </p>
                            </div>
                        </div>
                        <p style="font-family: var(--font-serif); font-size: 1.125rem; color: #fff; margin-bottom: 0.75rem;">
                            {{ $settings?->reception_venue ?? 'Reception Venue' }}
                        </p>
                        <div style="display: flex; flex-direction: column; gap: 0.5rem; font-size: 0.875rem; color: rgba(255,255,255,0.55);">
                            <p style="margin: 0;">🕑 Evening Reception</p>
                            <p style="margin: 0;">📍 {{ $settings?->reception_venue ?? 'Location TBA' }}</p>
                            <p style="font-size: 0.75rem; margin-top: 0.75rem; padding-top: 0.75rem; border-top: 1px solid rgba(255,255,255,0.1); color: rgba(255,255,255,0.3);">
                                Full address provided to confirmed guests via RSVP
                            </p>
                        </div>
                    </div>

                </div>

                <div style="text-align: center;">
                    <a href="/rsvp" style="display: inline-block; background: var(--color-gold); color: var(--color-obsidian); padding: 0.875rem 2rem; text-decoration: none; font-weight: 600; letter-spacing: 0.05em; font-size: 0.875rem; text-transform: uppercase; border: none; cursor: pointer; transition: all 0.3s ease;">
                        Confirm Your Attendance
                    </a>
                </div>
            </div>
        </section>

        {{-- Gift Section --}}
        <section style="padding: 4rem 1.5rem; background: var(--color-ivory);">
            <div style="max-width: 40rem; margin: 0 auto; text-align: center;">
                <p style="color: var(--color-gold); letter-spacing: 0.15em; font-size: 0.75rem; text-transform: uppercase; margin-bottom: 0.75rem; font-weight: 600;">
                    Care to Gift Us?
                </p>
                <h2 style="font-family: var(--font-serif); font-size: 2rem; font-weight: 400; color: var(--color-obsidian); margin: 0 0 1rem;">
                    Gift Information
                </h2>
                <p style="color: var(--color-muted); line-height: 1.8; font-size: 0.9375rem; margin-bottom: 2rem;">
                    Your presence is the greatest gift of all. However, if you'd like to bless us further,
                    we have a dedicated page with all our gift details.
                </p>
                <a href="/gifts" style="display: inline-flex; align-items: center; gap: 0.5rem; background: var(--color-gold); color: var(--color-obsidian); padding: 0.75rem 2rem; text-decoration: none; font-weight: 600; letter-spacing: 0.05em; font-size: 0.75rem; text-transform: uppercase; border: none; cursor: pointer; transition: all 0.3s ease;">
                    <svg style="width:14px;height:14px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"/>
                    </svg>
                    View Gift Details
                </a>
            </div>
        </section>

    @else

        {{-- No Chapters State --}}
        <section style="padding: 6rem 2rem; text-align: center; background: var(--color-ivory);">
            <p style="font-family: var(--font-serif); font-size: 1.5rem; color: var(--color-muted); margin: 0;">
                Our story is coming soon...
            </p>
        </section>

    @endif

</div>

<style>
    @media (max-width: 768px) {
        h1 {
            font-size: 2rem !important;
        }

        h2 {
            font-size: 1.5rem !important;
        }

        [style*="grid-template-columns: 1fr 1fr"] {
            grid-template-columns: 1fr !important;
        }
    }
</style>

@endsection