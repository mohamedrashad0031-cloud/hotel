<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StaffController extends Controller
{
    public function dashboard()
    {
        return view('staff.dashboard');
    }

    public function bookings()
    {
        return view('staff.bookings');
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
