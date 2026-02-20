@extends('layouts.guest')

@section('title','My Bookings')

@section('content')

<h2 class="text-2xl font-semibold text-green-700 mb-6">My Bookings</h2>

<table class="w-full border">
    <thead>
        <tr class="bg-gray-200">
            <th class="p-2 border">Room No</th>
            <th class="p-2 border">Room Type</th>
            <th class="p-2 border">Check In</th>
            <th class="p-2 border">Check Out</th>
            <th class="p-2 border">Booking Date</th>
            <th class="p-2 border">Status / Payment</th>
        </tr>
    </thead>
    <tbody>
    @forelse($bookings as $booking)
        <tr>
            <td class="p-2 border">{{ $booking->room->room_no ?? '-' }}</td>
            <td class="p-2 border">{{ $booking->room->type ?? '-' }}</td>
            <td class="p-2 border">{{ $booking->check_in_date }}</td>
            <td class="p-2 border">{{ $booking->check_out_date }}</td>
            <td class="p-2 border">{{ $booking->booking_date }}</td>
            <td class="p-2 border">
                @if($booking->status == 'pending')
                    <span class="text-yellow-600">Waiting for Admin Approval</span>
                @elseif($booking->status == 'Confirmed' && !$booking->payment)
                    <a href="{{ route('guest.booking.pay', $booking->id) }}" class="bg-green-600 text-white px-3 py-1 rounded">Pay Now</a>
                @elseif($booking->payment && $booking->payment->payment_status == 'completed')
                    <span class="text-green-600 font-semibold">Payment Completed</span>
                @endif
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="6" class="text-center p-4">No bookings found</td>
        </tr>
    @endforelse
    </tbody>
</table>

@endsection
