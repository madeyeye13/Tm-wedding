<?php

namespace App\Livewire\Admin;

use App\Models\Wish;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
class WishManager extends Component
{
    use WithPagination;

    public string $filter = 'pending';
    public string $search = '';

    public function approve(int $wishId): void
    {
        $wish = Wish::findOrFail($wishId);
        $wish->update(['is_visible' => true]);
        $this->dispatch('toast', type: 'success', message: 'Wish approved! 🎉');
    }

    public function reject(int $wishId): void
    {
        $wish = Wish::findOrFail($wishId);
        $wish->update(['is_visible' => false]);
        $this->dispatch('toast', type: 'success', message: 'Wish hidden.');
    }

    public function render()
    {
        $query = Wish::query();

        if ($this->filter === 'pending') {
            $query->where('is_visible', false);
        } elseif ($this->filter === 'approved') {
            $query->where('is_visible', true);
        }

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('name', 'like', "%{$this->search}%")
                    ->orWhere('message', 'like', "%{$this->search}%");
            });
        }

        $wishes = $query->latest('created_at')->paginate(10);

        return view('livewire.admin.wish-manager', [
            'wishes' => $wishes,
            'totalPending' => Wish::where('is_visible', false)->count(),
            'totalApproved' => Wish::where('is_visible', true)->count(),
        ]);
    }
}