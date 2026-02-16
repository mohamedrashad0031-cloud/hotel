<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Booking;
use Illuminate\Http\Request;

class AdminController extends Controller
{
public function dashboard()
{
    return view('admin.dashboard')
        ->with('success','TEST MESSAGE');
}


    public function store(LoginRequest $request)
{
    $request->authenticate();

    $request->session()->regenerate();

    return redirect()->intended(route('admin.dashboard'))
        ->with('success', 'Login successful. Welcome Admin!');
}


    public function guests()
    {
        $guests = User::where('role', 'guest')->get();
        return view('admin.guests', compact('guests'));
    }

    public function createGuest()
    {
        return view('admin.add-guest');
    }

    public function storeGuest(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'phone'    => 'required|string|max:20',
            'password' => 'required|min:6',
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'phone'    => $request->phone,
            'password' => bcrypt($request->password),
            'role'     => 'guest',
        ]);

        return redirect()->route('admin.guests')
                         ->with('success', 'Guest added successfully');
    }

    public function editGuest($id)
    {
        $guest = User::findOrFail($id);
        return view('admin.edit-guest', compact('guest'));
    }

    public function updateGuest(Request $request, $id)
    {
        $guest = User::findOrFail($id);

        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $guest->id,
            'phone' => 'required|string|max:20',
        ]);

        $guest->update([
            'name'  => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
        ]);

        return redirect()->route('admin.guests')
                         ->with('success', 'Guest updated successfully');
    }

    public function deleteGuest($id)
    {
        $guest = User::findOrFail($id);
        $guest->delete();

        return redirect()->route('admin.guests')
                         ->with('success', 'Guest deleted successfully');
    }

    public function staffs()
    {
        $staffs = User::where('role', 'staff')->get();
        return view('admin.staffs', compact('staffs'));
    }

    public function rooms()
    {
        return view('admin.rooms');
    }

    public function bookings()
    {
        $bookings = Booking::latest()->get();
        return view('admin.bookings', compact('bookings'));
    }

    public function payments()
    {
        return view('admin.payments');
    }

public function profile()
{
    // You can return a view for the profile page
    return view('admin.profile'); // make sure this view exists
}


    
    
    // ✅ Booking status update method
    public function updateBookingStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Pending,Confirmed,Cancelled,Payed',
        ]);

        $booking = Booking::findOrFail($id);
        $booking->status = $request->status;
        $booking->save();

        return redirect()->back()->with('success', 'Booking status updated!');
    }
}
