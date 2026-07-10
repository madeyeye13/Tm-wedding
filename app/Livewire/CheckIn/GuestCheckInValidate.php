<?php

namespace App\Livewire\CheckIn;

use App\Models\Rsvp;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.frontend')]
class GuestCheckInValidate extends Component
{
    public string $token = '';
    public ?Rsvp $rsvp = null;
    public string $errorMessage = '';

    public function mount(string $token): void
    {
        $this->token = $token;
        $this->rsvp = Rsvp::findByQrToken($token);

        if (!$this->rsvp) {
            $this->errorMessage = 'Invalid QR code.';
            return;
        }

        if (!$this->rsvp->attending) {
            $this->errorMessage = 'This RSVP was marked as not attending.';
            $this->rsvp = null;
            return;
        }
    }

    public function render()
    {
        return view('livewire.check-in.guest-check-in-validate');
    }
}