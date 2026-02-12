<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use carbon\carbon;

class StaffController extends Controller
{
    public function dashboard()
    {
        return view('staff.dashboard');
    }

    public function bookings()
    {

        $bookings = Booking::orderBy('created_at', 'desc')->get();


        return view('staff.bookings', compact('bookings'));
    }

     public function booking()
    {

        
  $bookings = Booking::whereDate('booking_date',carbon::today())->get();

        return view('staff.bookings', compact('bookings'));
    }

    public function rooms()
    {
        return view('staff.rooms');
    }

    public function profile()
    {
        return view('staff.profile');
    }
}
