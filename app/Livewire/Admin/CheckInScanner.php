<?php

namespace App\Livewire\Admin;

use App\Models\Rsvp;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.admin')]
class CheckInScanner extends Component
{
    // PIN Authentication
    public string $enteredPin = '';
    public bool $pinAuthenticated = false;
    public string $pinError = '';

    // Scanner inputs
    public string $manualToken = '';
    public ?Rsvp $scannedRsvp = null;
    public string $scanError = '';

    protected $listeners = ['scanQrCode'];

    public function mount(): void
    {
        // Check if PIN already in session
        if (session()->has('checkin_pin_authenticated')) {
            $this->pinAuthenticated = true;
        }
    }

    public function authenticatePin(): void
    {
        $this->pinError = '';

        if (empty($this->enteredPin)) {
            $this->pinError = 'Please enter the check-in PIN.';
            return;
        }

        $setting = Setting::first();

        if (!$setting || empty($setting->checkin_password)) {
            $this->pinError = 'Check-in PIN not configured. Contact admin.';
            return;
        }

        if ($this->enteredPin !== $setting->checkin_password) {
            $this->pinError = 'Invalid PIN. Please try again.';
            $this->enteredPin = '';
            return;
        }

        // PIN correct - authenticate for this session
        session()->put('checkin_pin_authenticated', true);
        session()->put('checkin_authenticated_at', now());
        $this->pinAuthenticated = true;
        $this->enteredPin = '';
    }

    /**
     * Called from JS when QR is scanned via camera
     */
    public function searchByQrData(string $qrData): void
    {
        $this->scanError = '';
        $this->manualToken = '';

        // Extract token from QR data if it's a URL
        $token = $qrData;
        if (strpos($qrData, 'checkin/') !== false) {
            // Extract token from URL like: .../checkin/abc123def456
            preg_match('/checkin\/([a-f0-9]+)/i', $qrData, $matches);
            if (isset($matches[1])) {
                $token = $matches[1];
            }
        }

        $rsvp = Rsvp::findByQrToken(trim($token));

        if (!$rsvp) {
            $this->scanError = 'Invalid QR code. Please try again.';
            $this->scannedRsvp = null;
            return;
        }

        if (!$rsvp->attending) {
            $this->scanError = 'This guest declined attendance.';
            $this->scannedRsvp = null;
            return;
        }

        $this->scannedRsvp = $rsvp;
    }

    /**
     * Manual token search
     */
    public function searchByToken(): void
    {
        if (empty($this->manualToken)) {
            $this->scanError = 'Please enter a token.';
            return;
        }

        $rsvp = Rsvp::findByQrToken($this->manualToken);

        if (!$rsvp) {
            $this->scanError = 'Token not found.';
            $this->scannedRsvp = null;
            return;
        }

        if (!$rsvp->attending) {
            $this->scanError = 'This guest declined attendance.';
            $this->scannedRsvp = null;
            return;
        }

        $this->scannedRsvp = $rsvp;
        $this->manualToken = '';
    }

    public function confirmCheckIn(): void
    {
        if (!$this->scannedRsvp) {
            $this->scanError = 'No guest selected.';
            return;
        }

        // Mark as checked in
        $this->scannedRsvp->update([
            'checked_in_at' => now(),
            'checked_in_by' => Auth::id(),
        ]);

        // Clear and reset for next guest
        $this->scannedRsvp = null;
        $this->scanError = '';
        $this->manualToken = '';

        // Dispatch to resume scanning
        $this->dispatch('resumeScanning');
    }

    public function clearSelection(): void
    {
        $this->scannedRsvp = null;
        $this->scanError = '';
        $this->manualToken = '';
    }

    public function logout(): void
    {
        session()->forget(['checkin_pin_authenticated', 'checkin_authenticated_at']);
        $this->pinAuthenticated = false;
        $this->enteredPin = '';
        $this->scannedRsvp = null;
    }

    public function render()
    {
        return view('livewire.admin.check-in-scanner');
    }
}