@extends('layouts.admin')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="mb-8">
        <h1 style="font-family: var(--font-serif); font-size: 2rem; color: var(--color-obsidian); margin-bottom: 0.5rem;">
            Welcome Back!
        </h1>
        <p style="color: var(--color-muted);">
            Manage your wedding details and guest information from here.
        </p>
    </div>

    {{-- Quick Stats (Placeholder) --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
        <div style="border: 1px solid var(--color-border); padding: 1.5rem; background: white;">
            <p style="color: var(--color-muted); font-size: 0.8125rem; text-transform: uppercase; letter-spacing: 0.1em; margin: 0;">Total RSVPs</p>
            <p style="font-family: var(--font-serif); font-size: 2.5rem; color: var(--color-gold); margin: 0.5rem 0;">{{ \App\Models\Rsvp::count() }}</p>
            <p style="color: var(--color-muted); font-size: 0.875rem; margin: 0;">Guests who have responded</p>
        </div>

        <div style="border: 1px solid var(--color-border); padding: 1.5rem; background: white;">
            <p style="color: var(--color-muted); font-size: 0.8125rem; text-transform: uppercase; letter-spacing: 0.1em; margin: 0;">Attending</p>
            <p style="font-family: var(--font-serif); font-size: 2.5rem; color: var(--color-gold); margin: 0.5rem 0;">{{ \App\Models\Rsvp::where('attending', true)->count() }}</p>
            <p style="color: var(--color-muted); font-size: 0.875rem; margin: 0;">Confirmed attendees</p>
        </div>

        <div style="border: 1px solid var(--color-border); padding: 1.5rem; background: white;">
            <p style="color: var(--color-muted); font-size: 0.8125rem; text-transform: uppercase; letter-spacing: 0.1em; margin: 0;">Wishes</p>
            <p style="font-family: var(--font-serif); font-size: 2.5rem; color: var(--color-gold); margin: 0.5rem 0;">{{ \App\Models\Wish::count() }}</p>
            <p style="color: var(--color-muted); font-size: 0.875rem; margin: 0;">Guest messages received</p>
        </div>
    </div>

    {{-- Quick Links --}}
    <div>
        <h2 style="font-family: var(--font-serif); font-size: 1.5rem; color: var(--color-obsidian); margin-bottom: 1.5rem;">
            Getting Started
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <a href="#" style="border: 1px solid var(--color-border); padding: 1.5rem; background: white; text-decoration: none; transition: all 0.2s; display: block;" class="hover:border-gold hover:shadow-sm">
                <h3 style="font-family: var(--font-serif); color: var(--color-gold); margin-bottom: 0.5rem;">Guest Management</h3>
                <p style="color: var(--color-muted); font-size: 0.875rem; margin: 0;">View and manage RSVP responses from your guests.</p>
            </a>

            <a href="#" style="border: 1px solid var(--color-border); padding: 1.5rem; background: white; text-decoration: none; transition: all 0.2s; display: block;" class="hover:border-gold hover:shadow-sm">
                <h3 style="font-family: var(--font-serif); color: var(--color-gold); margin-bottom: 0.5rem;">Check-in Scanner</h3>
                <p style="color: var(--color-muted); font-size: 0.875rem; margin: 0;">Scan QR codes at the event to confirm guest attendance.</p>
            </a>

            <a href="#" style="border: 1px solid var(--color-border); padding: 1.5rem; background: white; text-decoration: none; transition: all 0.2s; display: block;" class="hover:border-gold hover:shadow-sm">
                <h3 style="font-family: var(--font-serif); color: var(--color-gold); margin-bottom: 0.5rem;">Gallery & Content</h3>
                <p style="color: var(--color-muted); font-size: 0.875rem; margin: 0;">Manage photos, wishes, and memories from your guests.</p>
            </a>

            <a href="#" style="border: 1px solid var(--color-border); padding: 1.5rem; background: white; text-decoration: none; transition: all 0.2s; display: block;" class="hover:border-gold hover:shadow-sm">
                <h3 style="font-family: var(--font-serif); color: var(--color-gold); margin-bottom: 0.5rem;">Settings</h3>
                <p style="color: var(--color-muted); font-size: 0.875rem; margin: 0;">Update wedding details and manage your admin account.</p>
            </a>
        </div>
    </div>
</div>
@endsection