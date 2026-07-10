<?php

use Illuminate\Support\Facades\Route;

/**
 * PUBLIC FRONTEND ROUTES
 * These render views using the 'layouts.frontend' layout
 */

// Home page — will be a Livewire component or static Blade view
Route::get('/', function () {
    return view('pages.home');
})->name('home');

// Our Story page
Route::get('/our-story', function () {
    return view('pages.our-story');
})->name('our-story');

// Gallery page (public, may be password-gated)
Route::get('/gallery', \App\Livewire\Public\GalleryPage::class)->name('gallery');

// Wishes page
Route::get('/wishes', \App\Livewire\Public\WishesPage::class)->name('wishes');

// Gifts page
Route::get('/gifts', function () {
    return view('pages.gifts');
})->name('gifts');

// Memories page (conditionally visible based on settings)
Route::get('/memories', function () {
    return view('pages.memories');
})->name('memories');

/**
 * GUEST-FACING RSVP ROUTES
 * Routes that guests interact with
 */

// Initial RSVP form (create new RSVP)
// Livewire component: App\Livewire\Rsvp\RsvpForm
Route::get('/rsvp', \App\Livewire\Rsvp\RsvpForm::class)->name('rsvp.create');

// Guest edit their own RSVP via magic link token
// Livewire component: App\Livewire\Rsvp\RsvpEdit
Route::get('/rsvp/{token}/edit', \App\Livewire\Rsvp\RsvpEdit::class)->name('rsvp.edit');

// Guest check-in validation page (guest scans QR code and sees their info)
// Livewire component: App\Livewire\CheckIn\GuestCheckInValidate
Route::get('/checkin/{token}', \App\Livewire\CheckIn\GuestCheckInValidate::class)->name('checkin.validate');

/**
 * ADMIN DASHBOARD ROUTES
 * Protected by auth + authorization
 */

// Admin Login (guest only)
Route::middleware('guest')->group(function () {
    Route::get('/admin/login', \App\Livewire\Auth\Login::class)->name('login');
});

Route::middleware(['auth', 'verified'])->prefix('admin')->group(function () {
    // Admin home / dashboard overview
    Route::get('/', \App\Livewire\Admin\Dashboard::class)->name('admin.dashboard');

    // Logout
    Route::post('/logout', function () {
        auth()->logout();
        session()->invalidate();
        session()->regenerateToken();
        return redirect('/');
    })->name('admin.logout');

    // Settings Manager
    Route::get('/settings', \App\Livewire\Admin\SettingsManager::class)->name('admin.settings');

    // RSVP Management
    Route::get('/rsvps', \App\Livewire\Admin\RsvpManager::class)->name('admin.rsvps');

    // Check-in Scanner
    Route::get('/scanner', \App\Livewire\Admin\CheckInScanner::class)->name('admin.scanner');

    // Gallery Management
    Route::get('/gallery', \App\Livewire\Admin\GalleryManager::class)->name('admin.gallery');

    // Wishes Management
    Route::get('/wishes', \App\Livewire\Admin\WishManager::class)->name('admin.wishes');

    // Gifts Management — STAGE 5
    // Route::get('/gifts', \App\Livewire\Admin\GiftManager::class)->name('admin.gifts');

    // Users & Roles — STAGE 3
    // Route::get('/users', \App\Livewire\Admin\UserManager::class)->name('admin.users');
});

/**
 * GIFT PAYMENT ROUTES (Paystack/Flutterwave)
 * Webhooks for payment callbacks
 * TODO: Uncomment when implementing payment integration
 */

// Route::post('/webhooks/paystack', \App\Http\Controllers\PaystackWebhookController::class)->name('webhooks.paystack');
// Route::post('/webhooks/flutterwave', \App\Http\Controllers\FlutterwaveWebhookController::class)->name('webhooks.flutterwave');

/**
 * LARAVEL FORTIFY ROUTES (Auth)
 * Login, register, password reset, etc.
 * These are provided by Fortify (installed with Livewire starter kit)
 * Routes: /login, /register, /forgot-password, /reset-password, etc.
 */