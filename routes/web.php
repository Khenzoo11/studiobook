<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\BookingManagementController;
use App\Http\Controllers\User\PaymentController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\User\DashboardController;

Route::get('/', function () {
    return redirect('/booking');
});

Route::get('/booking', [BookingController::class, 'index']);
Route::post('/booking', [BookingController::class, 'store']);
Route::get('/booking/{booking}/edit', [BookingController::class, 'edit'])
    ->middleware('auth')
    ->name('booking.edit');

Route::put('/booking/{booking}', [BookingController::class, 'update'])
    ->middleware('auth')
    ->name('booking.update');

Route::patch('/booking/{booking}/cancel', [BookingController::class, 'cancel'])
    ->middleware('auth')
    ->name('booking.cancel');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

// Route khusus Admin
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::view('/dashboard', 'admin.dashboard')
            ->name('dashboard');

        Route::get('/bookings', [BookingManagementController::class, 'index'])->name('bookings.index');
        Route::get('/bookings/{booking}', [BookingManagementController::class, 'show'])->name('bookings.show');
        Route::patch('/bookings/{booking}/verify-payment', [BookingManagementController::class, 'verifyPayment'])->name('bookings.verify-payment');
        Route::patch('/bookings/{booking}/reject-payment', [BookingManagementController::class, 'rejectPayment'])->name('bookings.reject-payment');
        Route::patch('/bookings/{booking}/approve', [BookingManagementController::class, 'approve'])->name('bookings.approve');
        Route::patch('/bookings/{booking}/reject', [BookingManagementController::class, 'reject'])->name('bookings.reject');
        Route::patch('/bookings/{booking}/complete', [BookingManagementController::class, 'complete'])->name('bookings.complete');
    });

// Route khusus User
Route::middleware(['auth', 'role:user'])
    ->prefix('user')
    ->name('user.')
    ->group(function () {
        Route::view('/dashboard', 'user.dashboard')
            ->name('dashboard');

        Route::get('/bookings/{booking}/payment', [PaymentController::class, 'create'])->name('payments.create');
        Route::post('/bookings/{booking}/payment', [PaymentController::class, 'store'])->name('payments.store');
    });

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

require __DIR__.'/auth.php';