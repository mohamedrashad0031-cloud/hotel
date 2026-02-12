<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Room;
use App\Models\Booking;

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
        $bookings = Booking::with('room')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('guest.bookings', compact('bookings'));
    }

    public function payment()
    {
        return view('guest.payment');
    }

    public function rooms()
    {
        $rooms = Room::all();
        return view('guest.room', compact('rooms'));
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
