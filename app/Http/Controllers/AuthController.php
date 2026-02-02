<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{

    public function showRegister()
    {
        return view('auth.register');
    }


    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'phone'    => 'required|string|max:20',
            'nic'      => 'required|string|unique:users,nic',
            'address'  => 'required|string|max:255',
            'password' => 'required|string|min:6|confirmed',
        ]);

        
        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'phone'    => $request->phone,
            'nic'      => $request->nic,
            'address'  => $request->address,
            'password' => Hash::make($request->password),
        ]);

      
        return redirect('/login')->with('success', 'Account created successfully. Please login.');
    }


    public function showLogin()
    {
       
        return view('auth.login');
    }

 
  public function login(Request $request)
{
    $credentials = $request->validate([
        'email'    => 'required|email',
        'password' => 'required|string',
    ]);


    if (Auth::attempt($credentials)) {

        $request->session()->regenerate();

        $user = Auth::user(); 

        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        if ($user->role === 'staff') {
            return redirect()->route('staff.dashboard');
        }

        return redirect()->route('guest.dashboard');
    }

    return back()->withErrors([
        'email' => 'Invalid email or password.',
    ])->onlyInput('email');
}




    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'Logged out successfully.');
    }
}
