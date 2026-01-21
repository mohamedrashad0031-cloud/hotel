<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application.
|
*/

// --------------------
// PUBLIC ROUTES
// --------------------

// Landing page
Route::get('/', function () {
    return view('home'); // Replace with your landing page if different
});

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

// Login
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

// --------------------
// PROTECTED ROUTES
// --------------------
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', function () {
        return view('guest.dashboard'); // Create a dashboard.blade.php
    });

    // Logout
    Route::post('/logout', [AuthController::class, 'logout']);
});
