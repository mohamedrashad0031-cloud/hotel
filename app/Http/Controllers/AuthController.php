<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Show the register page
     */
    public function showRegister()
    {
        // Returns resources/views/auth/register.blade.php
        return view('auth.register');
    }

    /**
     * Handle user registration
     */
    public function register(Request $request)
    {
        // Validate input
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'phone'    => 'required|string|max:20',
            'nic'      => 'required|string|unique:users,nic',
            'address'  => 'required|string|max:255',
            'password' => 'required|string|min:6|confirmed',
        ]);

        // Create the user
        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'phone'    => $request->phone,
            'nic'      => $request->nic,
            'address'  => $request->address,
            'password' => Hash::make($request->password),
        ]);

        // Redirect to login with success message
        return redirect('/login')->with('success', 'Account created successfully. Please login.');
    }

    /**
     * Show the login page
     */
    public function showLogin()
    {
        // Returns resources/views/auth/login.blade.php
        return view('auth.login');
    }

    /**
     * Handle login
     */
  public function login(Request $request)
{
    $credentials = $request->validate([
        'email'    => 'required|email',
        'password' => 'required|string',
    ]);

    // 🔐 TRY TO LOGIN
    if (Auth::attempt($credentials)) {

        $request->session()->regenerate();

        $user = Auth::user(); // now NOT null ✅

        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        if ($user->role === 'staff') {
            return redirect()->route('staff.dashboard');
        }

        return redirect()->route('guest.dashboard');
    }

    // ❌ LOGIN FAIL
    return back()->withErrors([
        'email' => 'Invalid email or password.',
    ])->onlyInput('email');
}



    /**
     * Logout user
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'Logged out successfully.');
    }
}
