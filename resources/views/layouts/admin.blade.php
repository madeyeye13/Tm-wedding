@php
    $isAdmin = auth()->check() && auth()->user()->hasRole('admin');
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="icon" type="image/png" href="{{ asset("images/logo.png") }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="antialiased bg-ivory text-obsidian">
    <div class="flex min-h-screen">
        {{-- Sidebar (Desktop) --}}
        <aside class="hidden md:flex md:w-64 flex-col bg-white border-r border-border">
            <div class="p-6 border-b border-border">
                <a href="/admin" class="text-sm font-semibold" style="color: var(--color-gold);">
                    ← Wedding Admin
                </a>
            </div>

            <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto">
                {{-- Dashboard --}}
                <a href="/admin" class="block px-4 py-3 text-sm rounded-none {{ request()->is('admin') && !request()->is('admin/*') ? 'bg-gold/10 text-gold font-medium' : 'text-obsidian hover:bg-ivory' }} transition-colors">
                    📊 Dashboard
                </a>

                {{-- Guest Management --}}
                @can('admin.rsvps.view')
                    <div class="pt-4">
                        <p class="px-4 text-xs font-medium letter-spacing text-muted uppercase mb-2">👥 Guests</p>
                        <a href="/admin/rsvps" class="block px-4 py-2 text-sm rounded-none {{ request()->is('admin/rsvps') ? 'bg-gold/10 text-gold font-medium' : 'text-obsidian hover:bg-ivory' }} transition-colors">Guest List (RSVP)</a>
                        <a href="/admin/scanner" class="block px-4 py-2 text-sm rounded-none {{ request()->is('admin/scanner') ? 'bg-gold/10 text-gold font-medium' : 'text-obsidian hover:bg-ivory' }} transition-colors">Check-in Scanner</a>
                    </div>
                @endcan

                {{-- Content Management --}}
                @can('admin.wishes.view')
                    <div class="pt-4">
                        <p class="px-4 text-xs font-medium letter-spacing text-muted uppercase mb-2">📝 Content</p>
                        <a href="/admin/our-story" class="block px-4 py-2 text-sm rounded-none {{ request()->is('admin/our-story') ? 'bg-gold/10 text-gold font-medium' : 'text-obsidian hover:bg-ivory' }} transition-colors">Our Story</a>
                        <a href="/admin/gallery" class="block px-4 py-2 text-sm rounded-none {{ request()->is('admin/gallery') ? 'bg-gold/10 text-gold font-medium' : 'text-obsidian hover:bg-ivory' }} transition-colors">Gallery</a>
                        <a href="/admin/wishes" class="block px-4 py-2 text-sm rounded-none {{ request()->is('admin/wishes') ? 'bg-gold/10 text-gold font-medium' : 'text-obsidian hover:bg-ivory' }} transition-colors">Wishes</a>
                        <a href="/admin/memories" class="block px-4 py-2 text-sm rounded-none {{ request()->is('admin/memories') ? 'bg-gold/10 text-gold font-medium' : 'text-obsidian hover:bg-ivory' }} transition-colors">Memories</a>
                    </div>
                @endcan

                {{-- Gifts Management --}}
                @can('admin.wishes.view')
                    <div class="pt-4">
                        <p class="px-4 text-xs font-medium letter-spacing text-muted uppercase mb-2">🎁 Gifts</p>
                        <a href="/admin/gift-accounts" class="block px-4 py-2 text-sm rounded-none {{ request()->is('admin/gift-accounts') ? 'bg-gold/10 text-gold font-medium' : 'text-obsidian hover:bg-ivory' }} transition-colors">Gift Accounts</a>
                        <a href="/admin/gift-links" class="block px-4 py-2 text-sm rounded-none {{ request()->is('admin/gift-links') ? 'bg-gold/10 text-gold font-medium' : 'text-obsidian hover:bg-ivory' }} transition-colors">Gift Links</a>
                    </div>
                @endcan

                {{-- Admin Management --}}
                @can('admin.users.manage')
                    <div class="pt-4">
                        <p class="px-4 text-xs font-medium letter-spacing text-muted uppercase mb-2">⚙️ Admin</p>
                        <a href="/admin/settings" class="block px-4 py-2 text-sm rounded-none {{ request()->is('admin/settings') ? 'bg-gold/10 text-gold font-medium' : 'text-obsidian hover:bg-ivory' }} transition-colors">Settings</a>
                        <span class="block px-4 py-2 text-sm rounded-none text-muted opacity-50 cursor-not-allowed">Users & Staff (Coming Soon)</span>
                    </div>
                @endcan
            </nav>

            {{-- User Profile & Logout --}}
            <div class="p-4 border-t border-border space-y-3">
                <div class="px-4">
                    <p class="text-xs text-muted">Logged in as</p>
                    <p class="text-sm font-medium text-obsidian">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-muted mt-1">{{ auth()->user()->email }}</p>
                </div>
                <form action="{{ route('admin.logout') }}" method="POST" class="w-full">
                    @csrf
                    <button type="submit" class="btn-outline-gold w-full text-center" style="padding: 0.5rem; font-size: 0.8125rem;">
                        Logout
                    </button>
                </form>
            </div>
        </aside>

        {{-- Main Content --}}
        <main class="flex-1 flex flex-col">
            {{-- Mobile Header --}}
            <div class="md:hidden bg-white border-b border-border px-4 py-4 flex items-center justify-between sticky top-0 z-30">
                <span style="color: var(--color-gold);" class="font-semibold text-sm">Admin</span>
                <button id="mobile-menu-toggle" class="p-2 text-obsidian hover:text-gold transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>

            {{-- Mobile Menu --}}
            <div id="mobile-menu" class="hidden md:hidden bg-white border-b border-border p-4 space-y-2 overflow-y-auto" style="position: fixed; inset: 4rem 0 0; z-index: 40; max-height: calc(100vh - 4rem);">
                <a href="/admin" class="block px-4 py-2 text-sm rounded-none text-obsidian hover:bg-ivory">📊 Dashboard</a>
                <hr class="my-2 border-border">
                
                @can('admin.rsvps.view')
                    <p class="px-4 text-xs text-muted font-medium uppercase mt-3">👥 Guests</p>
                    <a href="/admin/rsvps" class="block px-4 py-2 text-sm rounded-none text-obsidian hover:bg-ivory">Guest List (RSVP)</a>
                    <a href="/admin/scanner" class="block px-4 py-2 text-sm rounded-none text-obsidian hover:bg-ivory">Check-in Scanner</a>
                @endcan

                @can('admin.wishes.view')
                    <p class="px-4 text-xs text-muted font-medium uppercase mt-3">📝 Content</p>
                    <a href="/admin/our-story" class="block px-4 py-2 text-sm rounded-none text-obsidian hover:bg-ivory">Our Story</a>
                    <a href="/admin/gallery" class="block px-4 py-2 text-sm rounded-none text-obsidian hover:bg-ivory">Gallery</a>
                    <a href="/admin/wishes" class="block px-4 py-2 text-sm rounded-none text-obsidian hover:bg-ivory">Wishes</a>
                    <a href="/admin/memories" class="block px-4 py-2 text-sm rounded-none text-obsidian hover:bg-ivory">Memories</a>
                    
                    <p class="px-4 text-xs text-muted font-medium uppercase mt-3">🎁 Gifts</p>
                    <a href="/admin/gift-accounts" class="block px-4 py-2 text-sm rounded-none text-obsidian hover:bg-ivory">Gift Accounts</a>
                    <a href="/admin/gift-links" class="block px-4 py-2 text-sm rounded-none text-obsidian hover:bg-ivory">Gift Links</a>
                @endcan

                @can('admin.users.manage')
                    <hr class="my-2 border-border">
                    <p class="px-4 text-xs text-muted font-medium uppercase mt-3">⚙️ Admin</p>
                    <a href="/admin/settings" class="block px-4 py-2 text-sm rounded-none text-obsidian hover:bg-ivory">Settings</a>
                @endcan

                <hr class="my-2 border-border">
                <p class="px-4 text-xs text-muted font-medium">{{ auth()->user()->email }}</p>
                <form action="{{ route('admin.logout') }}" method="POST" class="w-full mt-4">
                    @csrf
                    <button type="submit" class="btn-gold w-full text-center" style="padding: 0.5rem; font-size: 0.8125rem;">
                        Logout
                    </button>
                </form>
            </div>

            {{-- Page Content --}}
            <div class="flex-1 p-6 md:p-8 overflow-y-auto">
                @isset($slot)
                    {{ $slot }}
                @else
                    @yield('content')
                @endisset
            </div>
        </main>
    </div>

    @livewireScripts

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const toggle = document.getElementById('mobile-menu-toggle');
            const menu = document.getElementById('mobile-menu');
            
            if (toggle && menu) {
                toggle.addEventListener('click', function(e) {
                    e.preventDefault();
                    menu.classList.toggle('hidden');
                });
            }
        });
    </script>
</body>
</html>