<?php

namespace App\Livewire\Rsvp;

use App\Models\Rsvp;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Illuminate\Support\Facades\Mail;


#[Layout('layouts.frontend')]
class RsvpEdit extends Component
{
    // Token from URL
    public string $token = '';
    public ?Rsvp $rsvp = null;

    // Form fields
    #[Validate('required|string|max:100')]
    public string $full_name = '';

    #[Validate('nullable|string|max:20')]
    public string $phone = '';

    #[Validate('required|string')]
    public string $relationship = '';

    public bool $attending = true;

    #[Validate('nullable|integer|min:0|max:9')]
    public int $additional_guests = 0;

    public array $additional_guest_names = [];

    #[Validate('nullable|string|max:500')]
    public string $message = '';

    // UI states
    public string $step = 'edit'; // edit | confirm | success
    public string $confirmationCode = '';
    public string $originalData = ''; // For comparison

    public function mount(string $token): void
    {
        $this->token = $token;
        $this->rsvp = Rsvp::findByEditToken($token);

        if (!$this->rsvp) {
            abort(404, 'RSVP not found. Please check your link.');
        }

        // Load existing data
        $this->full_name = $this->rsvp->full_name;
        $this->phone = $this->rsvp->phone ?? '';
        $this->relationship = $this->rsvp->relationship;
        $this->attending = $this->rsvp->attending;
        $this->additional_guests = $this->rsvp->additional_guests ?? 0;
        $this->additional_guest_names = $this->rsvp->additional_guest_names ?? [];
        $this->message = $this->rsvp->message ?? '';

        // Store original for comparison
        $this->originalData = json_encode([
            'full_name' => $this->rsvp->full_name,
            'phone' => $this->rsvp->phone,
            'relationship' => $this->rsvp->relationship,
            'attending' => $this->rsvp->attending,
            'additional_guests' => $this->rsvp->additional_guests,
            'additional_guest_names' => $this->rsvp->additional_guest_names,
            'message' => $this->rsvp->message,
        ]);
    }

    public function submitChanges(): void
    {
        $this->validate();

        // Store temp data in session
        $newData = [
            'full_name' => $this->full_name,
            'phone' => $this->phone ?: null,
            'relationship' => $this->relationship,
            'attending' => $this->attending,
            'additional_guests' => $this->attending ? $this->additional_guests : 0,
            'additional_guest_names' => $this->attending && !empty($this->additional_guest_names) ? $this->additional_guest_names : null,
            'message' => $this->message ?: null,
        ];

        session()->put('rsvp_edit_data', $newData);
        session()->put('rsvp_edit_token', $this->token);

        // Generate and send confirmation code
        $code = strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));
        session()->put('rsvp_edit_confirmation_code', $code);

        // Send code to guest's email
        Mail::to($this->rsvp->email)->send(new \App\Mail\RsvpEditConfirmationCode($code, $this->rsvp));

        $this->step = 'confirm';
    }

    public function verifyConfirmationCode(): void
    {
        $this->validate(['confirmationCode' => 'required']);

        $storedCode = session()->get('rsvp_edit_confirmation_code');

        if ($this->confirmationCode !== $storedCode) {
            $this->addError('confirmationCode', 'Invalid confirmation code. Please check your email.');
            return;
        }

        // Get temp data and update RSVP
        $newData = session()->get('rsvp_edit_data');

        $this->rsvp->update($newData);

        // Regenerate tokens for security
        $this->rsvp->update([
            'edit_token' => Rsvp::generateEditToken(),
            'qr_token' => $newData['attending'] ? Rsvp::generateQrToken() : null,
        ]);

        // Send confirmation emails
        Mail::to($this->rsvp->email)->send(new \App\Mail\RsvpEditConfirmation($this->rsvp));
        Mail::to('mikkygraphix14@gmail.com')->send(new \App\Mail\RsvpNotificationToCouple($this->rsvp, 'updated'));

        // Clean up session
        session()->forget(['rsvp_edit_data', 'rsvp_edit_token', 'rsvp_edit_confirmation_code']);

        $this->step = 'success';
    }

    public function render()
    {
        return view('livewire.rsvp.rsvp-edit');
    }
}