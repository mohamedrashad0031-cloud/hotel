<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\RoomController;

// --------------------
// Public Routes
// --------------------
Route::get('/', function () {
    return view('home');
});

// Register
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

// Login
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

// Logout (for all users)
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


// --------------------
// Guest Routes
// --------------------
Route::middleware('auth')->prefix('guest')->name('guest.')->group(function () {
    Route::get('/dashboard', [GuestController::class, 'dashboard'])->name('dashboard');
    Route::get('/profile', [GuestController::class, 'profile'])->name('profile');
    Route::get('/bookings', [GuestController::class, 'booking'])->name('bookings');
    Route::get('/payments', [GuestController::class, 'payment'])->name('payments');
    Route::get('/rooms', [GuestController::class, 'rooms'])->name('rooms');
});


// --------------------
// Admin Routes
// --------------------
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {

    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Guests
    Route::get('/guests', [AdminController::class, 'guests'])->name('guests');
    Route::get('/guests/create', [AdminController::class, 'createGuest'])->name('guests.create');
    Route::post('/guests/store', [AdminController::class, 'storeGuest'])->name('guests.store');
    Route::get('/guests/edit/{id}', [AdminController::class, 'editGuest'])->name('guests.edit');
    Route::post('/guests/update/{id}', [AdminController::class, 'updateGuest'])->name('guests.update');
    Route::delete('/guests/delete/{id}', [AdminController::class, 'deleteGuest'])->name('guests.delete');

    // Staffs
    Route::get('/staffs', [AdminController::class, 'staffs'])->name('staffs');
    Route::get('/staffs/edit/{id}', [AdminController::class, 'editStaff'])->name('staffs.edit');
    Route::post('/staffs/update/{id}', [AdminController::class, 'updateStaff'])->name('staffs.update');
    Route::delete('/staffs/delete/{id}', [AdminController::class, 'deleteStaff'])->name('staffs.delete');

    // Rooms (only one route group!)
    Route::get('/rooms', [RoomController::class, 'index'])->name('rooms');
    Route::post('/rooms/store', [RoomController::class, 'store'])->name('rooms.store');
    Route::delete('/rooms/delete/{id}', [RoomController::class, 'delete'])->name('rooms.delete');

    // Other admin pages
    Route::get('/bookings', [AdminController::class, 'bookings'])->name('bookings');
    Route::get('/payments', [AdminController::class, 'payments'])->name('payments');
});


// --------------------
// Staff Routes
// --------------------
Route::middleware('auth')->prefix('staff')->name('staff.')->group(function () {
    Route::get('/dashboard', [StaffController::class, 'dashboard'])->name('dashboard');
    Route::get('/bookings', [StaffController::class, 'bookings'])->name('bookings');
    Route::get('/rooms', [StaffController::class, 'rooms'])->name('rooms');
    Route::get('/profile', [StaffController::class, 'profile'])->name('profile');
});
