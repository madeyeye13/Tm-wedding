<?php

namespace App\Livewire\Admin;

use App\Models\Rsvp;
use App\Models\Wish;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.admin')]
class Dashboard extends Component
{
    public function render()
    {
        // RSVP Metrics
        $totalRsvps = Rsvp::count();
        $attendingCount = Rsvp::where('attending', true)->count();
        $declinedCount = Rsvp::where('attending', false)->count();
        $totalHeadcount = Rsvp::where('attending', true)
            ->selectRaw('SUM(1 + COALESCE(additional_guests, 0)) as total')
            ->first()
            ->total ?? 0;

        // Check-in Metrics (checked_in_at is timestamp, not boolean)
        $checkedInCount = Rsvp::where('attending', true)->whereNotNull('checked_in_at')->count();
        $notCheckedInCount = Rsvp::where('attending', true)->whereNull('checked_in_at')->count();
        $checkinRate = $attendingCount > 0 ? round(($checkedInCount / $attendingCount) * 100) : 0;

        // Wishes Metrics
        $totalWishes = Wish::count();
        $pendingWishes = Wish::where('is_visible', false)->count();
        $approvedWishes = Wish::where('is_visible', true)->count();

        // Gallery Metrics
        $totalGalleryPhotos = \App\Models\GalleryImage::count();

        // Memories Metrics (approved is boolean, default true)
        $totalMemories = \App\Models\Memory::count();
        $pendingMemories = \App\Models\Memory::where('approved', false)->count();
        $approvedMemories = \App\Models\Memory::where('approved', true)->count();

        // Gift Metrics (enabled is boolean, not active)
        $totalGiftAccounts = \App\Models\GiftAccount::where('enabled', true)->count();
        $totalGiftAmount = \App\Models\GiftTransaction::where('status', 'success')->sum('amount') ?? 0;

        return view('livewire.admin.dashboard', [
            // RSVP
            'totalRsvps' => $totalRsvps,
            'attendingCount' => $attendingCount,
            'declinedCount' => $declinedCount,
            'totalHeadcount' => $totalHeadcount,
            'checkedInCount' => $checkedInCount,
            'notCheckedInCount' => $notCheckedInCount,
            'checkinRate' => $checkinRate,

            // Wishes
            'totalWishes' => $totalWishes,
            'pendingWishes' => $pendingWishes,
            'approvedWishes' => $approvedWishes,

            // Gallery
            'totalGalleryPhotos' => $totalGalleryPhotos,

            // Memories
            'totalMemories' => $totalMemories,
            'pendingMemories' => $pendingMemories,
            'approvedMemories' => $approvedMemories,

            // Gifts
            'totalGiftAccounts' => $totalGiftAccounts,
            'totalGiftAmount' => $totalGiftAmount,
        ]);
    }
}