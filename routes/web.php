<?php

use Illuminate\Support\Facades\Route;

/**
 * PUBLIC FRONTEND ROUTES
 */

// Home page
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
Route::get('/gifts', \App\Livewire\Public\GiftsPage::class)->name('gifts');

// Memories page (guest uploads)
Route::get('/memories', \App\Livewire\Public\MemoriesPage::class)->name('memories');



/**
 * GUEST-FACING RSVP ROUTES
 * Routes that guests interact with
 */

// Initial RSVP form (create new RSVP)
Route::get('/rsvp', \App\Livewire\Rsvp\RsvpForm::class)->name('rsvp.create');

// Guest edit their own RSVP via magic link token
Route::get('/rsvp/{token}/edit', \App\Livewire\Rsvp\RsvpEdit::class)->name('rsvp.edit');

// Guest check-in validation page
Route::get('/checkin/{token}', \App\Livewire\CheckIn\GuestCheckInValidate::class)->name('checkin.validate');

/**
 * QR CODE ROUTES
 * Guest access to view and download QR codes
 */
Route::get('/qr/{qrToken}', [\App\Http\Controllers\QrCodeDisplayController::class, 'show'])->name('qr.show');
Route::get('/qr/{qrToken}/download', [\App\Http\Controllers\QrCodeDisplayController::class, 'download'])->name('qr.download');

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

    // Memories Management
    Route::get('/memories', \App\Livewire\Admin\MemoriesManager::class)->name('admin.memories');

    // Gift Accounts Management
    Route::get('/gift-accounts', \App\Livewire\Admin\GiftAccountManager::class)->name('admin.gift-accounts');

    // Gift Links Management
    Route::get('/gift-links', \App\Livewire\Admin\GiftLinkManager::class)->name('admin.gift-links');

    // Our Story Management
    Route::get('/our-story', \App\Livewire\Admin\OurStoryManager::class)->name('admin.our-story');

    // Users & Roles — STAGE 3
    // Route::get('/users', \App\Livewire\Admin\UserManager::class)->name('admin.users');
});

/**
 * PAYMENT WEBHOOKS
 * Paystack/Flutterwave callbacks
 */

// Payment verification (Paystack callback redirect)
Route::get('/payment/verify/{reference}', \App\Livewire\Public\PaymentVerification::class)->name('payment.verify');

/**
 * PAYMENT WEBHOOKS
 * Paystack callback endpoint
 */
Route::post('/webhooks/paystack', [\App\Http\Controllers\PaystackWebhookController::class, 'handle'])->name('webhooks.paystack');