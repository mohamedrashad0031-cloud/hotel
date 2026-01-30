<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    
    public function dashboard()
    {
        return view('admin.dashboard');
    }

    public function guests()
    {
        $guests = User::where('role', 'guest')->get();
        return view('admin.guests', compact('guests'));
    }

    // Show the add guest form
    public function createGuest()
    {
        return view('admin.add-guest');
    }

    // Store a new guest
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

    // Show the edit guest form
    public function editGuest($id)
    {
        $guest = User::findOrFail($id);
        return view('admin.edit-guest', compact('guest'));
    }

    // Update guest details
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

    // Delete a guest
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
        return view('admin.bookings');
    }

    public function payments()
    {
        return view('admin.payments');
    }
}
