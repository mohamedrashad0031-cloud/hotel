@extends('layouts.staff')

@section('title', 'Rooms')

@section('content')

<!-- ✅ Success Message -->
@if(session('success'))
    <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
        {{ session('success') }}
    </div>
@endif

<div class="flex justify-between items-center mb-4">
    <h2 class="text-lg font-semibold">Rooms List</h2>

    <!-- Add Room Button -->
    <button id="addRoomBtn"
            class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
        Add Room
    </button>
</div>

<!-- Rooms Table -->
<table class="w-full border mt-4">
    <thead>
        <tr class="bg-gray-200">
            <th class="p-2 border">Room No</th>
            <th class="p-2 border">Type</th>
            <th class="p-2 border">Price</th>
            <th class="p-2 border">Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach($rooms as $room)
        <tr class="border">
            <td class="p-2 border">{{ $room->room_no }}</td>
            <td class="p-2 border">{{ $room->type }}</td>
            <td class="p-2 border">{{ $room->price }}</td>
            <td class="p-2 flex gap-2">
                <a href="{{ route('admin.rooms.edit', $room->id) }}"
                   class="bg-blue-500 text-white px-2 py-1 rounded hover:bg-blue-600">
                    Edit
                </a>

                <form action="{{ route('admin.rooms.delete', $room->id) }}"
                      method="POST"
                      onsubmit="return confirmDelete();">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="bg-red-500 text-white px-2 py-1 rounded hover:bg-red-600">
                        Delete
                    </button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<!-- Add Room Modal -->
<div id="addRoomModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden">
    <div class="bg-white p-6 rounded shadow-lg w-96">
        <h3 class="text-lg font-semibold mb-4">Add Room</h3>

        <form action="{{ route('admin.rooms.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label class="block mb-1">Room No</label>
                <input type="text" name="room_no" class="w-full border px-2 py-1 rounded" required>
            </div>

            <div class="mb-3">
                <label class="block mb-1">Type</label>
                <input type="text" name="type" class="w-full border px-2 py-1 rounded" required>
            </div>

            <div class="mb-3">
                <label class="block mb-1">Price</label>
                <input type="number" name="price" class="w-full border px-2 py-1 rounded" required>
            </div>

            <div class="flex justify-end gap-2">
                <button type="button" id="closeModalBtn"
                        class="px-3 py-1 bg-gray-300 rounded hover:bg-gray-400">
                    Cancel
                </button>

                <button type="submit"
                        class="px-3 py-1 bg-green-600 text-white rounded hover:bg-green-700">
                    Save
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Script -->
<script>
    const modal = document.getElementById('addRoomModal');
    const openBtn = document.getElementById('addRoomBtn');
    const closeBtn = document.getElementById('closeModalBtn');

    openBtn.addEventListener('click', () => modal.classList.remove('hidden'));
    closeBtn.addEventListener('click', () => modal.classList.add('hidden'));

    function confirmDelete() {
        return confirm("Are you sure you want to delete this room?");
    }
</script>

@endsection
