<div>
    {{-- Header --}}
    <div class="mb-12">
        <h1 style="font-family: var(--font-serif); font-size: 2.5rem; color: var(--color-obsidian); margin-bottom: 0.5rem;">
            Dashboard
        </h1>
        <p style="color: var(--color-muted); font-size: 0.9375rem;">
            Overview of your wedding website and guest management
        </p>
    </div>

    {{-- RSVP Section --}}
    <div class="mb-12">
        <h2 style="font-family: var(--font-serif); font-size: 1.5rem; color: var(--color-obsidian); margin-bottom: 1.5rem;">
            👥 Guest Management
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
            {{-- Total RSVPs --}}
            <div style="border: 1px solid var(--color-border); padding: 1.5rem; background: white;">
                <p style="color: var(--color-muted); font-size: 0.8125rem; text-transform: uppercase; letter-spacing: 0.1em; margin: 0;">Total RSVPs</p>
                <p style="font-family: var(--font-serif); font-size: 2.75rem; color: var(--color-gold); margin: 0.75rem 0;">{{ $totalRsvps }}</p>
                <p style="color: var(--color-muted); font-size: 0.875rem; margin: 0;">Responses received</p>
            </div>

            {{-- Attending --}}
            <div style="border: 1px solid var(--color-border); padding: 1.5rem; background: white;">
                <p style="color: var(--color-muted); font-size: 0.8125rem; text-transform: uppercase; letter-spacing: 0.1em; margin: 0;">✓ Attending</p>
                <p style="font-family: var(--font-serif); font-size: 2.75rem; color: #10b981; margin: 0.75rem 0;">{{ $attendingCount }}</p>
                <p style="color: var(--color-muted); font-size: 0.875rem; margin: 0;">Confirmed guests</p>
            </div>

            {{-- Declined --}}
            <div style="border: 1px solid var(--color-border); padding: 1.5rem; background: white;">
                <p style="color: var(--color-muted); font-size: 0.8125rem; text-transform: uppercase; letter-spacing: 0.1em; margin: 0;">✗ Declined</p>
                <p style="font-family: var(--font-serif); font-size: 2.75rem; color: #ef4444; margin: 0.75rem 0;">{{ $declinedCount }}</p>
                <p style="color: var(--color-muted); font-size: 0.875rem; margin: 0;">Unable to attend</p>
            </div>

            {{-- Total Headcount --}}
            <div style="border: 1px solid var(--color-border); padding: 1.5rem; background: white;">
                <p style="color: var(--color-muted); font-size: 0.8125rem; text-transform: uppercase; letter-spacing: 0.1em; margin: 0;">Total Headcount</p>
                <p style="font-family: var(--font-serif); font-size: 2.75rem; color: var(--color-gold); margin: 0.75rem 0;">{{ $totalHeadcount }}</p>
                <p style="color: var(--color-muted); font-size: 0.875rem; margin: 0;">Including guests</p>
            </div>

            {{-- Check-in Rate --}}
            <div style="border: 1px solid var(--color-border); padding: 1.5rem; background: white;">
                <p style="color: var(--color-muted); font-size: 0.8125rem; text-transform: uppercase; letter-spacing: 0.1em; margin: 0;">Check-in Rate</p>
                <p style="font-family: var(--font-serif); font-size: 2.75rem; color: var(--color-gold); margin: 0.75rem 0;">{{ $checkinRate }}%</p>
                <p style="color: var(--color-muted); font-size: 0.875rem; margin: 0;">{{ $checkedInCount }}/{{ $attendingCount }}</p>
            </div>
        </div>
    </div>

    {{-- Wishes Section --}}
    <div class="mb-12">
        <h2 style="font-family: var(--font-serif); font-size: 1.5rem; color: var(--color-obsidian); margin-bottom: 1.5rem;">
            💌 Wishes
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            {{-- Total Wishes --}}
            <div style="border: 1px solid var(--color-border); padding: 1.5rem; background: white;">
                <p style="color: var(--color-muted); font-size: 0.8125rem; text-transform: uppercase; letter-spacing: 0.1em; margin: 0;">Total Wishes</p>
                <p style="font-family: var(--font-serif); font-size: 2.5rem; color: var(--color-gold); margin: 0.75rem 0;">{{ $totalWishes }}</p>
            </div>

            {{-- Pending Wishes --}}
            <div style="border: 1px solid var(--color-border); padding: 1.5rem; background: white;">
                <p style="color: var(--color-muted); font-size: 0.8125rem; text-transform: uppercase; letter-spacing: 0.1em; margin: 0;">⏳ Pending Review</p>
                <p style="font-family: var(--font-serif); font-size: 2.5rem; color: #f59e0b; margin: 0.75rem 0;">{{ $pendingWishes }}</p>
                <a href="/admin/wishes?filter=pending" style="color: var(--color-gold); font-size: 0.875rem; text-decoration: underline;">Review now →</a>
            </div>

            {{-- Approved Wishes --}}
            <div style="border: 1px solid var(--color-border); padding: 1.5rem; background: white;">
                <p style="color: var(--color-muted); font-size: 0.8125rem; text-transform: uppercase; letter-spacing: 0.1em; margin: 0;">✓ Approved</p>
                <p style="font-family: var(--font-serif); font-size: 2.5rem; color: #10b981; margin: 0.75rem 0;">{{ $approvedWishes }}</p>
            </div>
        </div>
    </div>

    {{-- Memories Section --}}
    <div class="mb-12">
        <h2 style="font-family: var(--font-serif); font-size: 1.5rem; color: var(--color-obsidian); margin-bottom: 1.5rem;">
            📸 Memories
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            {{-- Total Memories --}}
            <div style="border: 1px solid var(--color-border); padding: 1.5rem; background: white;">
                <p style="color: var(--color-muted); font-size: 0.8125rem; text-transform: uppercase; letter-spacing: 0.1em; margin: 0;">Total Memories</p>
                <p style="font-family: var(--font-serif); font-size: 2.5rem; color: var(--color-gold); margin: 0.75rem 0;">{{ $totalMemories }}</p>
            </div>

            {{-- Pending Memories --}}
            <div style="border: 1px solid var(--color-border); padding: 1.5rem; background: white;">
                <p style="color: var(--color-muted); font-size: 0.8125rem; text-transform: uppercase; letter-spacing: 0.1em; margin: 0;">⏳ Pending Approval</p>
                <p style="font-family: var(--font-serif); font-size: 2.5rem; color: #f59e0b; margin: 0.75rem 0;">{{ $pendingMemories }}</p>
            </div>

            {{-- Approved Memories --}}
            <div style="border: 1px solid var(--color-border); padding: 1.5rem; background: white;">
                <p style="color: var(--color-muted); font-size: 0.8125rem; text-transform: uppercase; letter-spacing: 0.1em; margin: 0;">✓ Approved</p>
                <p style="font-family: var(--font-serif); font-size: 2.5rem; color: #10b981; margin: 0.75rem 0;">{{ $approvedMemories }}</p>
            </div>
        </div>
    </div>

    {{-- Gallery Section --}}
    <div class="mb-12">
        <h2 style="font-family: var(--font-serif); font-size: 1.5rem; color: var(--color-obsidian); margin-bottom: 1.5rem;">
            🖼️ Gallery
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            {{-- Total Photos --}}
            <div style="border: 1px solid var(--color-border); padding: 1.5rem; background: white;">
                <p style="color: var(--color-muted); font-size: 0.8125rem; text-transform: uppercase; letter-spacing: 0.1em; margin: 0;">Total Photos</p>
                <p style="font-family: var(--font-serif); font-size: 2.5rem; color: var(--color-gold); margin: 0.75rem 0;">{{ $totalGalleryPhotos }}</p>
                <p style="color: var(--color-muted); font-size: 0.875rem; margin: 0;">Published photos</p>
            </div>
        </div>
    </div>

    {{-- Gifts Section --}}
    <div class="mb-12">
        <h2 style="font-family: var(--font-serif); font-size: 1.5rem; color: var(--color-obsidian); margin-bottom: 1.5rem;">
            🎁 Gifts & Contributions
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            {{-- Total Accounts --}}
            <div style="border: 1px solid var(--color-border); padding: 1.5rem; background: white;">
                <p style="color: var(--color-muted); font-size: 0.8125rem; text-transform: uppercase; letter-spacing: 0.1em; margin: 0;">Active Gift Accounts</p>
                <p style="font-family: var(--font-serif); font-size: 2.5rem; color: var(--color-gold); margin: 0.75rem 0;">{{ $totalGiftAccounts }}</p>
            </div>

            {{-- Total Received --}}
            <div style="border: 1px solid var(--color-border); padding: 1.5rem; background: white;">
                <p style="color: var(--color-muted); font-size: 0.8125rem; text-transform: uppercase; letter-spacing: 0.1em; margin: 0;">Total Received</p>
                <p style="font-family: var(--font-serif); font-size: 2.5rem; color: #10b981; margin: 0.75rem 0;">₦{{ number_format($totalGiftAmount, 0) }}</p>
            </div>
        </div>
    </div>

    {{-- Quick Actions --}}
    <div class="mt-16 pt-8 border-t border-border">
        <h2 style="font-family: var(--font-serif); font-size: 1.5rem; color: var(--color-obsidian); margin-bottom: 1.5rem;">
            Quick Actions
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @can('admin.wishes.view')
                <a href="/admin/wishes" style="border: 1px solid var(--color-border); padding: 1.5rem; background: white; text-decoration: none; transition: all 0.2s; display: block;" class="hover:border-gold">
                    <p style="font-size: 1.25rem; margin: 0 0 0.5rem;">💌</p>
                    <h3 style="font-family: var(--font-serif); color: var(--color-gold); margin-bottom: 0.5rem;">Manage Wishes</h3>
                    <p style="color: var(--color-muted); font-size: 0.875rem; margin: 0;">Review and approve guest wishes</p>
                </a>
            @endcan

            <a href="#" style="border: 1px solid var(--color-border); padding: 1.5rem; background: white; text-decoration: none; transition: all 0.2s; display: block;" class="hover:border-gold">
                <p style="font-size: 1.25rem; margin: 0 0 0.5rem;">📸</p>
                <h3 style="font-family: var(--font-serif); color: var(--color-gold); margin-bottom: 0.5rem;">Manage Memories</h3>
                <p style="color: var(--color-muted); font-size: 0.875rem; margin: 0;">Approve shared memories & videos</p>
            </a>

            <a href="#" style="border: 1px solid var(--color-border); padding: 1.5rem; background: white; text-decoration: none; transition: all 0.2s; display: block;" class="hover:border-gold">
                <p style="font-size: 1.25rem; margin: 0 0 0.5rem;">👥</p>
                <h3 style="font-family: var(--font-serif); color: var(--color-gold); margin-bottom: 0.5rem;">Guest List</h3>
                <p style="color: var(--color-muted); font-size: 0.875rem; margin: 0;">View and manage RSVP responses</p>
            </a>

            <a href="#" style="border: 1px solid var(--color-border); padding: 1.5rem; background: white; text-decoration: none; transition: all 0.2s; display: block;" class="hover:border-gold">
                <p style="font-size: 1.25rem; margin: 0 0 0.5rem;">✓</p>
                <h3 style="font-family: var(--font-serif); color: var(--color-gold); margin-bottom: 0.5rem;">Check-in Scanner</h3>
                <p style="color: var(--color-muted); font-size: 0.875rem; margin: 0;">Scan QR codes on event day</p>
            </a>

            <a href="#" style="border: 1px solid var(--color-border); padding: 1.5rem; background: white; text-decoration: none; transition: all 0.2s; display: block;" class="hover:border-gold">
                <p style="font-size: 1.25rem; margin: 0 0 0.5rem;">🎁</p>
                <h3 style="font-family: var(--font-serif); color: var(--color-gold); margin-bottom: 0.5rem;">Gift Management</h3>
                <p style="color: var(--color-muted); font-size: 0.875rem; margin: 0;">Manage gift accounts & donations</p>
            </a>

            <a href="#" style="border: 1px solid var(--color-border); padding: 1.5rem; background: white; text-decoration: none; transition: all 0.2s; display: block;" class="hover:border-gold">
                <p style="font-size: 1.25rem; margin: 0 0 0.5rem;">⚙️</p>
                <h3 style="font-family: var(--font-serif); color: var(--color-gold); margin-bottom: 0.5rem;">Settings</h3>
                <p style="color: var(--color-muted); font-size: 0.875rem; margin: 0;">Configure wedding details</p>
            </a>
        </div>
    </div>
</div>