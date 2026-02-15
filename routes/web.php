<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Public landing page
Route::get('/', function () {
    return view('welcome');
});

// Authenticated dashboard — redirects based on role
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Profile routes (all authenticated users)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ── Barber Routes ────────────────────────────────────────────────
Route::middleware(['auth', 'role:barber'])->prefix('barber')->name('barber.')->group(function () {
    Route::get('/appointments', function () {
        return view('barber.appointments');
    })->name('appointments');

    Route::get('/availability', function () {
        return view('barber.availability');
    })->name('availability');
});

// ── Owner Routes (non-Filament) ──────────────────────────────────
Route::middleware(['auth', 'role:owner'])->prefix('owner')->name('owner.')->group(function () {
    // Owner-specific routes will be added here or via Filament
});

require __DIR__.'/auth.php';
