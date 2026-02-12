@extends('layouts.staff')
@section('title','Bookings')
@section('content')

<h2 class="text-lg font-semibold mb-4">Guest Bookings (Staff View)</h2>

<table class="w-full border">
    <thead>
        <tr class="bg-gray-200">
            <th class="p-2 border">Guest</th>
            <th class="p-2 border">Room No</th>
            <th class="p-2 border">Room Type</th>
            <th class="p-2 border">Check In</th>
            <th class="p-2 border">Check Out</th>
            <th class="p-2 border">Booking Date</th>
            <th class="p-2 border">Status</th>
        </tr>
    </thead>

    <tbody>
    @forelse($bookings as $booking)
        <tr>
            <td class="p-2 border">{{ $booking->guest->name ?? 'Guest' }}</td>
            <td class="p-2 border">{{ $booking->room->room_no ?? '-' }}</td>
            <td class="p-2 border">{{ $booking->room->type ?? '-' }}</td>
            <td class="p-2 border">{{ $booking->check_in_date }}</td>
            <td class="p-2 border">{{ $booking->check_out_date }}</td>
            <td class="p-2 border">{{ $booking->booking_date }}</td>
            <td class="p-2 border">{{ $booking->status }}</td>
        </tr>
    @empty
        <tr>
            <td colspan="7" class="text-center p-4">No bookings found</td>
        </tr>
    @endforelse
    </tbody>
</table>

@endsection
