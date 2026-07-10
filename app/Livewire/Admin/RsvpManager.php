<?php

namespace App\Livewire\Admin;

use App\Models\Rsvp;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
class RsvpManager extends Component
{
    use WithPagination;

    #[Url]
    public string $search = '';

    #[Url]
    public string $filter = 'all'; // all | attending | declined | checked_in | pending

    #[Url]
    public string $sortBy = 'created_at'; // created_at | name | attending

    #[Url]
    public string $sortOrder = 'desc'; // asc | desc

    public ?Rsvp $selectedRsvp = null;
    public bool $showDetailModal = false;
    public bool $showEditModal = false;

    // Edit form
    public string $editName = '';
    public string $editEmail = '';
    public string $editPhone = '';
    public string $editRelationship = '';
    public bool $editAttending = true;
    public int $editAdditionalGuests = 0;
    public array $editGuestNames = [];
    public string $editMessage = '';

    public function mount(): void
    {
        // Initialize pagination
        $this->resetPage();
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingFilter(): void
    {
        $this->resetPage();
    }

    public function updatingSortBy(): void
    {
        $this->resetPage();
    }

    public function viewDetails(Rsvp $rsvp): void
    {
        $this->selectedRsvp = $rsvp;
        $this->showDetailModal = true;
    }

    public function closeDetailModal(): void
    {
        $this->selectedRsvp = null;
        $this->showDetailModal = false;
    }

    public function editRsvp(Rsvp $rsvp): void
    {
        $this->selectedRsvp = $rsvp;
        $this->editName = $rsvp->full_name;
        $this->editEmail = $rsvp->email;
        $this->editPhone = $rsvp->phone ?? '';
        $this->editRelationship = $rsvp->relationship;
        $this->editAttending = $rsvp->attending;
        $this->editAdditionalGuests = $rsvp->additional_guests ?? 0;
        $this->editGuestNames = $rsvp->additional_guest_names ?? [];
        $this->editMessage = $rsvp->message ?? '';

        $this->showEditModal = true;
        $this->showDetailModal = false;
    }

    public function saveChanges(): void
    {
        $this->validate([
            'editName' => 'required|string|max:100',
            'editEmail' => 'required|email',
            'editPhone' => 'nullable|string|max:20',
            'editRelationship' => 'required|string',
        ]);

        if (!$this->selectedRsvp) {
            return;
        }

        $this->selectedRsvp->update([
            'full_name' => $this->editName,
            'email' => $this->editEmail,
            'phone' => $this->editPhone ?: null,
            'relationship' => $this->editRelationship,
            'attending' => $this->editAttending,
            'additional_guests' => $this->editAttending ? $this->editAdditionalGuests : 0,
            'additional_guest_names' => $this->editAttending && !empty($this->editGuestNames) ? $this->editGuestNames : null,
            'message' => $this->editMessage ?: null,
        ]);

        // Regenerate QR if attendance changed
        if ($this->editAttending && !$this->selectedRsvp->qr_token) {
            $this->selectedRsvp->update(['qr_token' => Rsvp::generateQrToken()]);
        } elseif (!$this->editAttending && $this->selectedRsvp->qr_token) {
            $this->selectedRsvp->update(['qr_token' => null]);
        }

        $this->dispatch('toast', type: 'success', message: 'RSVP updated!');
        $this->closeEditModal();
    }

    public function closeEditModal(): void
    {
        $this->showEditModal = false;
        $this->selectedRsvp = null;
    }

    public function deleteRsvp(Rsvp $rsvp): void
    {
        $rsvp->delete();
        $this->dispatch('toast', type: 'success', message: 'RSVP deleted.');
        $this->closeDetailModal();
    }

    public function resendEmail(Rsvp $rsvp): void
    {
        // Send email based on RSVP state
        \Mail::to($rsvp->email)->send(new \App\Mail\RsvpConfirmation($rsvp));
        $this->dispatch('toast', type: 'success', message: 'Email sent to ' . $rsvp->email);
    }

    public function toggleCheckIn(Rsvp $rsvp): void
    {
        if ($rsvp->isCheckedIn()) {
            $rsvp->update(['checked_in_at' => null, 'checked_in_by' => null]);
            $this->dispatch('toast', type: 'success', message: 'Check-in removed.');
        } else {
            $rsvp->update(['checked_in_at' => now(), 'checked_in_by' => auth()->id()]);
            $this->dispatch('toast', type: 'success', message: 'Guest checked in!');
        }
    }

    public function render()
    {
        $query = Rsvp::query();

        // Search
        if (!empty($this->search)) {
            $query->where(function ($q) {
                $q->where('full_name', 'like', "%{$this->search}%")
                    ->orWhere('email', 'like', "%{$this->search}%")
                    ->orWhere('phone', 'like', "%{$this->search}%");
            });
        }

        // Filter
        match ($this->filter) {
            'attending' => $query->where('attending', true),
            'declined' => $query->where('attending', false),
            'checked_in' => $query->whereNotNull('checked_in_at'),
            'pending' => $query->whereNull('checked_in_at')->where('attending', true),
            default => null, // all
        };

        // Sort
        $query->orderBy($this->sortBy, $this->sortOrder);

        $rsvps = $query->paginate(15);

        $stats = [
            'total' => Rsvp::count(),
            'attending' => Rsvp::where('attending', true)->count(),
            'declined' => Rsvp::where('attending', false)->count(),
            'checkedIn' => Rsvp::whereNotNull('checked_in_at')->count(),
            'totalHeadcount' => Rsvp::where('attending', true)
                ->selectRaw('SUM(1 + COALESCE(additional_guests, 0)) as total')
                ->first()
                ->total ?? 0,
        ];

        return view('livewire.admin.rsvp-manager', [
            'rsvps' => $rsvps,
            'stats' => $stats,
        ]);
    }
}