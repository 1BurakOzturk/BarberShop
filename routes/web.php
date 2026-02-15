<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Public landing page
Route::get('/', function () {
    return view('welcome');
});

// Authenticated dashboard — redirects based on role
Route::get('/dashboard', function () {
    $user = auth()->user();
    $nextAppointment = null;
    
    // Check for next appointment if user can be a customer
    if ($user) {
        $nextAppointment = \App\Models\Appointment::where('customer_id', $user->id)
            ->where('start_at', '>=', now())
            ->whereIn('status', ['confirmed', 'pending'])
            ->orderBy('start_at', 'asc')
            ->with(['service', 'barber'])
            ->first();
    }

    return view('dashboard', compact('nextAppointment'));
})->middleware(['auth', 'verified'])->name('dashboard');

// Profile routes (all authenticated users)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ── Booking Routes (Customer Flow) ───────────────────────────────
Route::middleware(['auth'])->group(function () {
    Route::get('/book', [\App\Http\Controllers\BookingController::class, 'create'])->name('booking.create');
    Route::get('/book/confirm', [\App\Http\Controllers\BookingController::class, 'showConfirm'])->name('booking.showConfirm');
    Route::post('/book', [\App\Http\Controllers\BookingController::class, 'store'])->name('booking.store');
    
    Route::get('/my-appointments', [\App\Http\Controllers\BookingController::class, 'index'])->name('my-appointments');
    Route::post('/appointments/{appointment}/cancel', [\App\Http\Controllers\BookingController::class, 'cancel'])->name('appointments.cancel');
});

// ── Barber Routes ────────────────────────────────────────────────
Route::middleware(['auth', 'role:barber'])->prefix('barber')->name('barber.')->group(function () {
    Route::get('/appointments', [\App\Http\Controllers\BarberController::class, 'appointments'])->name('appointments');
    Route::post('/appointments/{appointment}/status', [\App\Http\Controllers\BarberController::class, 'updateStatus'])->name('appointments.status');
    
    Route::get('/availability', [\App\Http\Controllers\BarberController::class, 'availability'])->name('availability');
    Route::post('/availability', [\App\Http\Controllers\BarberController::class, 'storeDayOff'])->name('availability.store');
    Route::delete('/availability/{dayOff}', [\App\Http\Controllers\BarberController::class, 'destroyDayOff'])->name('availability.destroy');
});

// ── Services (Public/Auth Index, Owner Management) ────────────────
Route::middleware(['auth'])->group(function () {
    Route::get('/services', [\App\Http\Controllers\ServiceController::class, 'index'])->name('services.index');
});

// ── Owner Routes (non-Filament) ──────────────────────────────────
Route::middleware(['auth', 'role:owner'])->prefix('owner')->group(function () {
    // Dashboard & Reports
    Route::get('/dashboard', [\App\Http\Controllers\ReportController::class, 'dashboard'])->name('owner.dashboard');

    // Services Management
    Route::name('services.')->group(function () {
        Route::get('/services/create', [\App\Http\Controllers\ServiceController::class, 'create'])->name('create');
        Route::post('/services', [\App\Http\Controllers\ServiceController::class, 'store'])->name('store');
        Route::get('/services/{service}/edit', [\App\Http\Controllers\ServiceController::class, 'edit'])->name('edit');
        Route::put('/services/{service}', [\App\Http\Controllers\ServiceController::class, 'update'])->name('update');
        Route::delete('/services/{service}', [\App\Http\Controllers\ServiceController::class, 'destroy'])->name('destroy');
    });

    // Finance Management
    Route::name('finance.')->group(function () {
        Route::get('/incomes', [\App\Http\Controllers\FinanceController::class, 'incomes'])->name('incomes');
        Route::post('/incomes', [\App\Http\Controllers\FinanceController::class, 'storeIncome'])->name('incomes.store');
        Route::delete('/incomes/{income}', [\App\Http\Controllers\FinanceController::class, 'destroyIncome'])->name('incomes.destroy');
        
        // Expense Management
        Route::get('/expenses', [\App\Http\Controllers\FinanceController::class, 'expenses'])->name('expenses');
        Route::post('/expenses', [\App\Http\Controllers\FinanceController::class, 'storeExpense'])->name('expenses.store');
        Route::delete('/expenses/{expense}', [\App\Http\Controllers\FinanceController::class, 'destroyExpense'])->name('expenses.destroy');
    });
});

require __DIR__.'/auth.php';
