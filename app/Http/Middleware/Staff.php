<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class Staff
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        // Check if user is logged in and role is staff
        if (Auth::check() && Auth::user()->role === 'staff') {
            return $next($request);
        }

        // Otherwise redirect to login or guest dashboard
        return redirect('/login')->with('error', 'Unauthorized access.');
    }
}
