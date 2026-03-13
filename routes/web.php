<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\QrRedirectController;
use App\Http\Controllers\VcardPublicController;
use Illuminate\Support\Facades\Route;

// ─── Public routes (no auth) ─────────────────────────────────────
Route::get('/go/{code}', QrRedirectController::class)->name('qr.redirect');

// ─── Auth routes (Breeze) ────────────────────────────────────────
require __DIR__.'/auth.php';

// ─── Authenticated routes ────────────────────────────────────────
Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/', DashboardController::class)->name('dashboard');
    Route::view('profile', 'profile')->name('profile');

    // ─── Organization-scoped routes ──────────────────────────────
    Route::prefix('organizations/{organization}')
        ->middleware('org')
        ->name('org.')
        ->group(function () {

            // Organization settings & members
            Route::view('settings', 'organizations.settings')->name('settings');
            Route::view('members', 'organizations.members')->name('members');

            // QR Codes
            Route::prefix('qr')->name('qr.')->group(function () {
                Route::view('/', 'qr.index')->name('index');
                Route::view('create', 'qr.create')->name('create');
                Route::view('{qrCode}/edit', 'qr.edit')->name('edit');
            });

            // Signatures
            Route::prefix('signatures')->name('signatures.')->group(function () {
                Route::view('/', 'signatures.index')->name('index');
                Route::view('create', 'signatures.create')->name('create');
                Route::view('{signature}/edit', 'signatures.edit')->name('edit');
            });

            // VCards
            Route::prefix('vcards')->name('vcards.')->group(function () {
                Route::view('/', 'vcards.index')->name('index');
                Route::view('create', 'vcards.create')->name('create');
                Route::view('{vcard}/edit', 'vcards.edit')->name('edit');
            });
        });
});

// ─── VCard public page (must be last — catches /{org}/{vcard}) ───
Route::get('/{orgSlug}/{vcardSlug}', VcardPublicController::class)->name('vcard.public');
