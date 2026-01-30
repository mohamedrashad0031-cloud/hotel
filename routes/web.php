<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\Admin\AdminController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('home');
});

// Register
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

// Login
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

/*
|--------------------------------------------------------------------------
| Guest Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->prefix('guest')->name('guest.')->group(function () {
    Route::get('/dashboard', [GuestController::class, 'dashboard'])->name('dashboard');
    Route::get('/profile', [GuestController::class, 'profile'])->name('profile');
    Route::get('/bookings', [GuestController::class, 'booking'])->name('bookings');
    Route::get('/payments', [GuestController::class, 'payment'])->name('payments');
    Route::get('/rooms', [GuestController::class, 'rooms'])->name('rooms');

    Route::post('/logout', [GuestController::class, 'logout'])->name('logout');
});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Guests
    Route::get('/guests', [AdminController::class, 'guests'])->name('guests');
    Route::get('/guests/create', [AdminController::class, 'createGuest'])->name('guests.create');
    Route::post('/guests/store', [AdminController::class, 'storeGuest'])->name('guests.store');
    Route::get('/guests/edit/{id}', [AdminController::class, 'editGuest'])->name('guests.edit');
    Route::post('/guests/update/{id}', [AdminController::class, 'updateGuest'])->name('guests.update');
    Route::delete('/guests/delete/{id}', [AdminController::class, 'deleteGuest'])->name('guests.delete');

    // Staffs
    Route::get('/staffs', [AdminController::class, 'staffs'])->name('staffs');

    // Other admin pages
    Route::get('/rooms', [AdminController::class, 'rooms'])->name('rooms');
    Route::get('/bookings', [AdminController::class, 'bookings'])->name('bookings');
    Route::get('/payments', [AdminController::class, 'payments'])->name('payments');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

/*
|--------------------------------------------------------------------------
| Staff Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->prefix('staff')->name('staff.')->group(function () {
    Route::get('/dashboard', [StaffController::class, 'dashboard'])->name('dashboard');
    Route::get('/bookings', [StaffController::class, 'bookings'])->name('bookings');
    Route::get('/rooms', [StaffController::class, 'rooms'])->name('rooms');
    Route::get('/profile', [StaffController::class, 'profile'])->name('profile');
});
