<?php

namespace App\Livewire\Auth;

use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.auth')]
class Login extends Component
{
    public string $email = '';
    public string $password = '';
    public bool $remember = false;
    public bool $showPassword = false;
    public string $errorMessage = '';

    public function togglePasswordVisibility(): void
    {
        $this->showPassword = !$this->showPassword;
    }

    public function login(): void
    {
        $this->errorMessage = '';

        $credentials = $this->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        if (Auth::attempt($credentials, $this->remember)) {
            $user = Auth::user();

            // Check if user is admin or staff (has any admin role)
            if (!$user->hasAnyRole(['admin', 'staff-scanner'])) {
                Auth::logout();
                $this->errorMessage = 'You do not have permission to access the admin panel.';
                $this->dispatch('toast', type: 'error', message: $this->errorMessage);
                return;
            }

            session()->regenerate();
            $this->dispatch('toast', type: 'success', message: 'Welcome back! You have been logged in successfully.');
            $this->redirect('/admin');
            return;
        }

        $this->errorMessage = 'The provided credentials are incorrect.';
        $this->dispatch('toast', type: 'error', message: $this->errorMessage);
    }

    public function render()
    {
        return view('livewire.auth.login');
    }
}