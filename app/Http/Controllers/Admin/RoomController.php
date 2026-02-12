<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function index()
    {
        $rooms = Room::all();

        // ✅ Pass success message automatically
        return view('admin.rooms', compact('rooms'));
    }

    public function store(Request $request)
    {
        // Validate input
        $request->validate([
            'room_no' => 'required',
            'type'    => 'required',
            'price'   => 'required|numeric'
        ]);

        // Save room
        Room::create($request->only(['room_no','type','price']));

        // ✅ Redirect back with success message
        return redirect()
            ->route('admin.rooms')
            ->with('success', 'Room added successfully!');
    }

    public function edit($id)
    {
        $room = Room::findOrFail($id);
        return view('admin.rooms-edit', compact('room'));
    }

    public function update(Request $request, $id)
    {
        $room = Room::findOrFail($id);

        $room->update($request->only(['room_no','type','price']));

        return redirect()
            ->route('admin.rooms')
            ->with('success', 'Room updated successfully!');
    }

    public function destroy($id)
    {
        Room::findOrFail($id)->delete();

        return redirect()
            ->route('admin.rooms')
            ->with('success', 'Room deleted successfully!');
    }
}
