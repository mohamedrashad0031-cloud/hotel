<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Room;
use App\Models\Booking;
use App\Models\Payment;
use Stripe\Stripe;
use Stripe\PaymentIntent;
class GuestController extends Controller
{
    // Dashboard
    public function dashboard()
    {
        return view('guest.dashboard');
    }

    public function payment()
{
    $payments = Payment::whereHas('booking', function ($q) {+
        $q->where('user_id', Auth::id());
    })
    ->latest()
    ->get();

    return view('guest.payments', compact('payments'));
}

    // Profile
    public function profile()
    {
        return view('guest.profile');
    }

    // Booking list
    public function booking()
    {
        $bookings = Booking::with('room')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('guest.bookings', compact('bookings'));
    }

    // Rooms
    public function rooms()
    {
        $rooms = Room::all();
        return view('guest.room', compact('rooms'));
    }

    // Logout
    public function logout(Request $request)    
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }

 public function payPage(Booking $booking)
{
    if($booking->user_id != auth()->id()){
        abort(403, "Unauthorized");
    }
    return view('guest.booking-pay', compact('booking'));
}

public function processPayment(Request $request, Booking $booking)
{
    if($booking->user_id != auth()->id()){
        abort(403);
    }

    \Stripe\Stripe::setApiKey(config('services.stripe.secret'));

    try {
        $intent = \Stripe\PaymentIntent::create([
            'amount' => 1000, // 10 USD in cents
            'currency' => 'usd',
            'payment_method' => $request->payment_method,
            'confirm' => true,
            'automatic_payment_methods' => [
                'enabled' => true,
                'allow_redirects' => 'never'
            ],
        ]);

        $booking->payment()->create([
            'payment_date'   => now(),
            'amount'         => 1000,
            'payment_method' => 'card',
            'payment_status' => 'completed',
        ]);

        return response()->json(['success' => true]);

    } catch (\Exception $e) {
        return response()->json(['success' => false, 'message' => $e->getMessage()]);
    }
}

    
}
