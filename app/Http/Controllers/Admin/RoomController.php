<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function index()
    {
        $rooms = Room::latest()->paginate(10);
        return view('admin.rooms.index', compact('rooms'));
    }

    public function create()
    {
        return view('admin.rooms.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'type'           => 'required|in:single,double,suite,deluxe',
            'description'    => 'nullable|string',
            'price_per_night'=> 'required|numeric|min:0',
            'capacity'       => 'required|integer|min:1|max:20',
            'is_available'   => 'boolean',
        ]);

        $validated['is_available'] = $request->has('is_available');

        Room::create($validated);

        return redirect()->route('admin.rooms.index')
            ->with('success', 'Room created successfully.');
    }

    public function edit(Room $room)
    {
        return view('admin.rooms.edit', compact('room'));
    }

    public function update(Request $request, Room $room)
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'type'           => 'required|in:single,double,suite,deluxe',
            'description'    => 'nullable|string',
            'price_per_night'=> 'required|numeric|min:0',
            'capacity'       => 'required|integer|min:1|max:20',
            'is_available'   => 'boolean',
        ]);

        $validated['is_available'] = $request->has('is_available');

        $room->update($validated);

        return redirect()->route('admin.rooms.index')
            ->with('success', 'Room updated successfully.');
    }

    public function destroy(Room $room)
    {
        $room->delete();
        return redirect()->route('admin.rooms.index')
            ->with('success', 'Room deleted successfully.');
    }
}
