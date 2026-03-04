<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;

class GuestBookingController extends Controller
{


public function index()
{
    $bookings = Booking::all();

    return view('guest.bookings', compact('bookings'));
}


    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id'       => 'required|integer',
            'room_id'        => 'required|integer',
            'check_in_date'  => 'required|date',
            'check_out_date' => 'required|date|after_or_equal:check_in_date',
            'booking_date'   => 'required|date',
            'status'         => 'required|in:Confirmed,Cancelled',
        ]);

        Booking::create([
            'user_id'       => $validated['user_id'],
            'room_id'        => $validated['room_id'],
            'check_in_date'  => $validated['check_in_date'],
            'check_out_date' => $validated['check_out_date'],
            'booking_date'   => $validated['booking_date'],
            'status'         => 'pending',

            
        ]);

        
        

        return redirect()
                ->back()
                ->with('success', 'Room booked successfully');
    }

    
}
