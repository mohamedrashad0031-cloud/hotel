@extends('layouts.guest')

@section('title','Rooms')

@section('content')

@section('content')

@if(session('success'))
    <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-2 rounded">
        {{ session('success') }}
    </div>
@endif

<h2 class="text-2xl font-semibold text-green-700 mb-6">
    Available Rooms
</h2>


<table class="w-full border border-green-200 rounded-lg overflow-hidden text-sm">
    <thead class="bg-[#d1f7dc]">
        <tr>
            <th class="p-3 border">Room No</th>
            <th class="p-3 border">Type</th>
            <th class="p-3 border">Price</th>
            <th class="p-3 border">Action</th>
        </tr>
    </thead>

    <tbody>
    @forelse($rooms as $room)
        <tr class="border-t border-green-200">
            <td class="p-3">{{ $room->room_no }}</td>
            <td class="p-3">{{ $room->type }}</td>
            <td class="p-3">{{ $room->price }}</td>
            <td class="p-3">
                <button
                    class="bg-green-600 text-white px-3 py-1 rounded text-xs"
                    onclick="openBookingModal({{ $room->id }})">
                    Book
                </button>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="4" class="p-4 text-center text-green-600">
                No rooms available
            </td>
        </tr>
    @endforelse
    </tbody>
</table>


<!-- Booking Modal -->
<div id="bookingModal"
     class="fixed inset-0 bg-black/50 hidden flex items-center justify-center z-50">

    <div class="bg-white p-6 rounded-lg w-full max-w-md">

        <h3 class="text-lg font-semibold mb-4 text-green-700">
            Book Room
        </h3>

        <form method="POST" action="{{ route('guest.bookings.store') }}">
            @csrf

            <!-- guest_id -->
            <div class="mb-3">
                <label class="block text-sm mb-1">Guest ID</label>
                <input type="number" name="user_id"
                       class="w-full border px-2 py-1 rounded"
                       required>
            </div>

            <!-- room_id -->
            <div class="mb-3">
                <label class="block text-sm mb-1">Room ID</label>
                <input type="number" id="room_id_input" name="room_id"
                       class="w-full border px-2 py-1 rounded"
                       readonly required>
            </div>

            <div class="mb-3">
                <label class="block text-sm mb-1">Check in date</label>
                <input type="date" name="check_in_date"
                       class="w-full border px-2 py-1 rounded" required>
            </div>

            <div class="mb-3">
                <label class="block text-sm mb-1">Check out date</label>
                <input type="date" name="check_out_date"
                       class="w-full border px-2 py-1 rounded" required>
            </div>

            <div class="mb-3">
                <label class="block text-sm mb-1">Booking date</label>
                <input type="date" name="booking_date"
                       class="w-full border px-2 py-1 rounded" required>
            </div>

            <div class="mb-4">
                <label class="block text-sm mb-1">Status</label>
                <select name="status" class="w-full border px-2 py-1 rounded" required>
                    <option value="Confirmed">Confirmed</option>
                    <option value="Cancelled">Cancelled</option>
                </select>
            </div>

            <div class="flex justify-end gap-2">
                <button type="button"
                        onclick="closeBookingModal()"
                        class="px-3 py-1 bg-gray-300 rounded">
                    Cancel
                </button>

                <button type="submit"
                        class="px-3 py-1 bg-green-600 text-white rounded">
                    Book Now
                </button>
            </div>

        </form>
    </div>
</div>


<script>
    function openBookingModal(roomId)
    {
        document.getElementById('room_id_input').value = roomId;
        document.getElementById('bookingModal').classList.remove('hidden');
    }

    function closeBookingModal()
    {
        document.getElementById('bookingModal').classList.add('hidden');
    }
</script>

@endsection
