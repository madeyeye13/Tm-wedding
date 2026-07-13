<?php

namespace App\Livewire\Public;

use App\Jobs\SendWishNotificationJob;
use App\Models\Wish;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.frontend')]
class WishesPage extends Component
{
    use WithPagination;

    public string $name = '';
    public string $message = '';
    public bool $submitted = false;

    protected $rules = [
        'name' => 'required|string|min:2|max:100',
        'message' => 'required|string|min:10|max:1000',
    ];

    public function submitWish(): void
    {
        $validated = $this->validate();

        $wish = Wish::create([
            'name' => $validated['name'],
            'message' => $validated['message'],
            'is_visible' => false, // Admin must approve first
        ]);

        // Send notification email to couple via job queue
        SendWishNotificationJob::dispatch($wish);

        // Reset form
        $this->name = '';
        $this->message = '';
        $this->submitted = true;

        $this->dispatch('toast', type: 'success', message: 'Thank you! Your wish has been received. We\'ll share it shortly. 💛');
    }

    public function resetForm(): void
    {
        $this->submitted = false;
    }

    public function react(int $wishId, string $reactionType): void
    {
        $wish = Wish::findOrFail($wishId);
        
        // Get reactions from session
        $sessionKey = "wish_reactions_" . request()->ip();
        $reactions = session()->get($sessionKey, []);
        
        $reactionKey = "{$wishId}_{$reactionType}";
        
        if (isset($reactions[$reactionKey])) {
            // Already reacted - remove it
            unset($reactions[$reactionKey]);
            if ($reactionType === 'heart') {
                $wish->decrement('heart_count');
            } else {
                $wish->decrement('congrats_count');
            }
        } else {
            // New reaction - add it
            $reactions[$reactionKey] = true;
            if ($reactionType === 'heart') {
                $wish->increment('heart_count');
            } else {
                $wish->increment('congrats_count');
            }
        }
        
        session()->put($sessionKey, $reactions);
    }

    public function render()
    {
        $approvedWishes = Wish::where('is_visible', true)
            ->latest('created_at')
            ->paginate(9);

        // Get user's reactions from session
        $sessionKey = "wish_reactions_" . request()->ip();
        $reactions = session()->get($sessionKey, []);
        
        $myReactions = collect();
        foreach ($approvedWishes as $wish) {
            $myReactions[$wish->id] = collect([
                'heart' => isset($reactions["{$wish->id}_heart"]),
                'congrats' => isset($reactions["{$wish->id}_congrats"]),
            ]);
        }

        return view('livewire.public.wishes-page', [
            'wishes' => $approvedWishes,
            'myReactions' => $myReactions,
        ]);
    }
}