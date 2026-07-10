<?php

namespace App\Livewire\Admin;

use App\Models\Setting;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Component;

#[Layout('layouts.admin')]
class SettingsManager extends Component
{
    public ?Setting $setting = null;

    // Check-in section
    #[Validate('nullable|string|min:4|max:10')]
    public string $checkin_password = '';

    public string $newCheckinPassword = '';
    public string $confirmPassword = '';
    public bool $showPasswordForm = false;
    public string $passwordStatus = ''; // success | error

    public function mount(): void
    {
        $this->setting = Setting::first();
        $this->checkin_password = $this->setting?->checkin_password ?? '';
    }

    public function togglePasswordForm(): void
    {
        $this->showPasswordForm = !$this->showPasswordForm;
        $this->newCheckinPassword = '';
        $this->confirmPassword = '';
        $this->passwordStatus = '';
    }

    public function updateCheckinPassword(): void
    {
        $this->validate([
            'newCheckinPassword' => 'required|string|min:4|max:10',
            'confirmPassword' => 'required|same:newCheckinPassword',
        ], [
            'confirmPassword.same' => 'Passwords do not match.',
        ]);

        if (!$this->setting) {
            $this->passwordStatus = 'error';
            return;
        }

        $this->setting->update([
            'checkin_password' => $this->newCheckinPassword,
        ]);

        $this->checkin_password = $this->newCheckinPassword;
        $this->passwordStatus = 'success';
        $this->showPasswordForm = false;
        $this->newCheckinPassword = '';
        $this->confirmPassword = '';

        // Auto-hide success message after 3 seconds
        $this->dispatch('showSuccessMessage');
    }

    public function render()
    {
        return view('livewire.admin.settings-manager', [
            'setting' => $this->setting,
        ]);
    }
}