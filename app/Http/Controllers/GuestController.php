<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GuestController extends Controller
{
    public function dashboard()
    {
        return view('guest.dashboard');
    }

    public function profile()
    {
        return view('guest.profile');
    }

    public function booking()
    {
        return view('guest.bookings');
    }

    public function payment()
    {
        return view('guest.payment');
    }

    public function rooms()
    {
        return view('guest.rooms');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
