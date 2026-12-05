
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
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

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

require __DIR__.'/auth.php';
