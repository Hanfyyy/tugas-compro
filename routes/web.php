<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\Owner;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicKostController;
use Illuminate\Support\Facades\Route;

// ---------- Publik ----------
Route::get('/', [PublicKostController::class, 'home'])->name('home');
Route::get('/kos', [PublicKostController::class, 'index'])->name('kosts.index');
Route::get('/kos/{kost}', [PublicKostController::class, 'show'])->name('kosts.show');

// ---------- Redirect dashboard berdasarkan role ----------
Route::get('/dashboard', function () {
    return redirect()->route(match (auth()->user()->role) {
        'admin' => 'admin.dashboard',
        'pemilik' => 'owner.dashboard',
        default => 'user.dashboard',
    });
})->middleware('auth')->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ---------- Panel Pelanggan ----------
Route::middleware(['auth', 'role:pelanggan'])->group(function () {
    Route::get('/user/dashboard', [BookingController::class, 'dashboard'])->name('user.dashboard');
    Route::patch('/user/profile', [BookingController::class, 'updateProfile'])->name('user.profile.update');
    Route::get('/user/bookings', [BookingController::class, 'index'])->name('user.bookings');
    Route::post('/kos/{kost}/booking', [BookingController::class, 'store'])->name('bookings.store');
    Route::delete('/user/bookings/{booking}', [BookingController::class, 'destroy'])->name('bookings.destroy');
});

// ---------- Panel Pemilik ----------
Route::middleware(['auth', 'role:pemilik'])->prefix('owner')->name('owner.')->group(function () {
    Route::get('/dashboard', [Owner\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('kosts', Owner\KostController::class)->except('show');
    Route::get('/bookings', [Owner\BookingController::class, 'index'])->name('bookings.index');
    Route::patch('/bookings/{booking}/approve', [Owner\BookingController::class, 'approve'])->name('bookings.approve');
    Route::patch('/bookings/{booking}/reject', [Owner\BookingController::class, 'reject'])->name('bookings.reject');
});

// ---------- Panel Admin ----------
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/kosts', [Admin\KostController::class, 'index'])->name('kosts.index');
    Route::patch('/kosts/{kost}/approve', [Admin\KostController::class, 'approve'])->name('kosts.approve');
    Route::patch('/kosts/{kost}/reject', [Admin\KostController::class, 'reject'])->name('kosts.reject');
    Route::delete('/kosts/{kost}', [Admin\KostController::class, 'destroy'])->name('kosts.destroy');
    Route::get('/users', [Admin\UserController::class, 'index'])->name('users.index');
    Route::delete('/users/{user}', [Admin\UserController::class, 'destroy'])->name('users.destroy');
    Route::get('/bookings', [Admin\BookingController::class, 'index'])->name('bookings.index');
});

require __DIR__.'/auth.php';
