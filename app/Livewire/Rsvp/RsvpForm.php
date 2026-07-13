<?php

namespace App\Livewire\Rsvp;

use App\Models\Rsvp;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Illuminate\Support\Facades\Mail;


#[Layout('layouts.frontend')]
class RsvpForm extends Component
{
    // Step tracking
    public string $step = 'email'; // email | details | attendance | message | success

    // Email lookup
    #[Validate('required|email')]
    public string $email = '';
    
    public ?Rsvp $existingRsvp = null;

    // Step 1: Basic Details
    #[Validate('required|string|max:100')]
    public string $full_name = '';

    #[Validate('nullable|string|max:20')]
    public string $phone = '';

    #[Validate('required|string')]
    public string $relationship = '';

    // Step 2: Attendance
    public bool $attending = true;

    #[Validate('nullable|integer|min:0|max:9')]
    public int $additional_guests = 0;

    public array $additional_guest_names = [];

    // Step 3: Message
    #[Validate('nullable|string|max:500')]
    public string $message = '';

    // QR Code for display on success
    public ?string $qrToken = null;
    public ?string $qrCodeUrl = null;

    // Confirmation code for edits
    public string $confirmationCode = '';
    public string $confirmationCodeRequired = '';

    public function checkEmail(): void
    {
        $this->validateOnly('email');

        $this->existingRsvp = Rsvp::where('email', $this->email)->first();

        if ($this->existingRsvp) {
            // Load their existing data
            $this->full_name = $this->existingRsvp->full_name;
            $this->phone = $this->existingRsvp->phone ?? '';
            $this->relationship = $this->existingRsvp->relationship;
            $this->attending = $this->existingRsvp->attending;
            $this->additional_guests = $this->existingRsvp->additional_guests ?? 0;
            $this->additional_guest_names = $this->existingRsvp->additional_guest_names ?? [];
            $this->message = $this->existingRsvp->message ?? '';
        }

        $this->step = 'details';
    }

    public function nextStep(): void
    {
        match ($this->step) {
            'details' => $this->validateAndMoveToAttendance(),
            'attendance' => $this->moveToMessage(),
            'message' => $this->submitRsvp(),
        };
    }

    public function previousStep(): void
    {
        match ($this->step) {
            'details' => $this->step = 'email',
            'attendance' => $this->step = 'details',
            'message' => $this->step = 'attendance',
        };
    }

    private function validateAndMoveToAttendance(): void
    {
        $this->validate([
            'full_name' => 'required|string|max:100',
            'phone' => 'nullable|string|max:20',
            'relationship' => 'required|string',
        ]);

        $this->step = 'attendance';
    }

    private function moveToMessage(): void
    {
        $this->step = 'message';
    }

    private function submitRsvp(): void
    {
        $this->validate([
            'message' => 'nullable|string|max:500',
        ]);

        if ($this->existingRsvp) {
            // Update existing RSVP
            $this->updateExistingRsvp();
        } else {
            // Create new RSVP
            $this->createNewRsvp();
        }
    }

    private function createNewRsvp(): void
    {
        $rsvp = Rsvp::create([
            'full_name' => $this->full_name,
            'email' => $this->email,
            'phone' => $this->phone ?: null,
            'relationship' => $this->relationship,
            'attending' => $this->attending,
            'additional_guests' => $this->attending ? $this->additional_guests : 0,
            'additional_guest_names' => $this->attending && !empty($this->additional_guest_names) ? $this->additional_guest_names : null,
            'message' => $this->message ?: null,
            'edit_token' => Rsvp::generateEditToken(),
            'qr_token' => $this->attending ? Rsvp::generateQrToken() : null,
        ]);

        // Store QR token for display on success page
        if ($this->attending && $rsvp->qr_token) {
            $this->qrToken = $rsvp->qr_token;
            $this->qrCodeUrl = route('checkin.validate', $rsvp->qr_token);
        }

        // Queue confirmation email (not sending directly)
        Mail::to($rsvp->email)->queue(new \App\Mail\RsvpConfirmation($rsvp));

        // Queue couple notification
        Mail::to('mikkygraphix14@gmail.com')->queue(new \App\Mail\RsvpNotificationToCouple($rsvp, 'created'));

        $this->existingRsvp = $rsvp;
        $this->step = 'success';
    }

    private function updateExistingRsvp(): void
    {
        // Send confirmation code via email
        $code = strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));
        
        session()->put('rsvp_confirmation_code', $code);
        session()->put('rsvp_confirmation_email', $this->email);
        session()->put('rsvp_temp_data', [
            'full_name' => $this->full_name,
            'phone' => $this->phone,
            'relationship' => $this->relationship,
            'attending' => $this->attending,
            'additional_guests' => $this->attending ? $this->additional_guests : 0,
            'additional_guest_names' => $this->attending && !empty($this->additional_guest_names) ? $this->additional_guest_names : null,
            'message' => $this->message,
        ]);

        // Queue confirmation code email
        Mail::to($this->email)->queue(new \App\Mail\RsvpConfirmationCode($code, $this->existingRsvp));

        $this->step = 'confirm';
    }

    public function verifyConfirmationCode(): void
    {
        $this->validate(['confirmationCode' => 'required']);

        $storedCode = session()->get('rsvp_confirmation_code');

        if ($this->confirmationCode !== $storedCode) {
            $this->addError('confirmationCode', 'Invalid confirmation code. Please check your email.');
            return;
        }

        $tempData = session()->get('rsvp_temp_data');
        $this->existingRsvp->update($tempData);

        // Regenerate edit token for security
        $this->existingRsvp->update([
            'edit_token' => Rsvp::generateEditToken(),
            'qr_token' => $tempData['attending'] ? Rsvp::generateQrToken() : null,
        ]);

        // Store QR token for display on success page (if attending)
        if ($tempData['attending'] && $this->existingRsvp->qr_token) {
            $this->qrToken = $this->existingRsvp->qr_token;
            $this->qrCodeUrl = route('checkin.validate', $this->existingRsvp->qr_token);
        }

        // Queue confirmation emails
        Mail::to($this->email)->queue(new \App\Mail\RsvpEditConfirmation($this->existingRsvp));
        Mail::to('mikkygraphix14@gmail.com')->queue(new \App\Mail\RsvpNotificationToCouple($this->existingRsvp, 'updated'));

        // Clean up session
        session()->forget(['rsvp_confirmation_code', 'rsvp_confirmation_email', 'rsvp_temp_data']);

        $this->step = 'success';
    }

    public function render()
    {
        return view('livewire.rsvp.rsvp-form', [
            'qrCode' => $this->qrToken ? \SimpleSoftwareIO\QrCode\Facades\QrCode::size(300)->generate($this->qrCodeUrl) : null,
        ]);
    }
}