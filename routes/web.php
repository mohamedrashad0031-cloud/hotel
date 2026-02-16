<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\GuestBookingController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\RoomController;



Route::get('/', function () {
    return view('home');
});


// Auth


Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');




Route::middleware('auth')
    ->prefix('guest')
    ->name('guest.')
    ->group(function () {

        Route::get('/dashboard', [GuestController::class, 'dashboard'])->name('dashboard');
        Route::get('/profile', [GuestController::class, 'profile'])->name('profile');
        Route::get('/bookings', [GuestController::class, 'booking'])->name('bookings');
        Route::get('/payments', [GuestController::class, 'payment'])->name('payments');
        Route::get('/rooms', [GuestController::class, 'rooms'])->name('rooms');

        Route::post('/bookings/store', [GuestBookingController::class, 'store'])
            ->name('bookings.store');

        Route::post('/logout', [GuestController::class, 'logout'])->name('logout');
    });




Route::middleware('auth')
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        // Guests
        Route::get('/guests', [AdminController::class, 'guests'])->name('guests');
        Route::get('/admin.profile', [AdminController::class, 'profile'])->name('admin.profile');
        Route::get('/guests/create', [AdminController::class, 'createGuest'])->name('guests.create');
        Route::post('/guests/store', [AdminController::class, 'storeGuest'])->name('guests.store');
        Route::get('/guests/edit/{id}', [AdminController::class, 'editGuest'])->name('guests.edit');
        Route::post('/guests/update/{id}', [AdminController::class, 'updateGuest'])->name('guests.update');
        Route::delete('/guests/delete/{id}', [AdminController::class, 'deleteGuest'])->name('guests.delete');
       Route::get('/profile', [AdminController::class, 'profile'])->name('profile');


        // Staffs
        Route::get('/staffs', [AdminController::class, 'staffs'])->name('staffs');
        Route::get('/staffs/edit/{id}', [AdminController::class, 'editStaff'])->name('staffs.edit');
        Route::post('/staffs/update/{id}', [AdminController::class, 'updateStaff'])->name('staffs.update');
        Route::delete('/staffs/delete/{id}', [AdminController::class, 'deleteStaff'])->name('staffs.delete');

        // Rooms
        Route::get('/rooms', [RoomController::class, 'index'])->name('rooms');
        Route::post('/rooms/store', [RoomController::class, 'store'])->name('rooms.store');
        Route::get('/rooms/edit/{id}', [RoomController::class, 'edit'])->name('rooms.edit');
        Route::post('/rooms/update/{id}', [RoomController::class, 'update'])->name('rooms.update');
        Route::delete('/rooms/delete/{id}', [RoomController::class, 'destroy'])->name('rooms.delete');

        // Bookings & Payments
        Route::get('/bookings', [AdminController::class, 'bookings'])->name('bookings');
        Route::get('/payments', [AdminController::class, 'payments'])->name('payments');

        // Booking status update
        Route::post('/bookings/{id}/status', [AdminController::class, 'updateBookingStatus'])
            ->name('bookings.updateStatus');
    });




Route::middleware('auth')
    ->prefix('staff')
    ->group(function () {

        Route::get('/dashboard', [StaffController::class, 'dashboard'])->name('staff.dashboard');
        Route::get('/bookings', [StaffController::class, 'bookings'])->name('staff.bookings');
        Route::get('/booking', [StaffController::class,'booking'])->name('staff.booking');
        Route::get('/rooms', [StaffController::class, 'rooms'])->name('staff.rooms');
        Route::get('/profile', [StaffController::class, 'profile'])->name('staff.profile');

    });