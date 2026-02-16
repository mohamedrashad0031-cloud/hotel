<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Room; // Import Room model
use Carbon\Carbon; // Fix capitalization

class StaffController extends Controller
{
    // Staff dashboard
    public function dashboard()
    {
        return view('staff.dashboard');
    }

    // Show all bookings
    public function bookings()
    {
        $bookings = Booking::orderBy('created_at', 'desc')->get();
        return view('staff.bookings', compact('bookings'));
    }

    // Show today's bookings
    public function booking()
    {
        $bookings = Booking::whereDate('booking_date', Carbon::today())->get();
        return view('staff.bookings', compact('bookings'));
    }

    // Show all rooms
    public function rooms()
    {
        $rooms = Room::all();
        return view('staff.rooms', compact('rooms'));
    }

    // Show staff profile
    public function profile()
    {
        return view('staff.profile');
    }
}
