<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $bookings = auth()->user()->bookings()->with('room')->latest()->get();
        return view('bookings.index', compact('bookings'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'room_id'   => 'required|exists:rooms,id',
            'check_in'  => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
            'guests'    => 'required|integer|min:1|max:10',
            'notes'     => 'nullable|string|max:500',
        ]);

        $room = Room::findOrFail($validated['room_id']);

        $nights = \Carbon\Carbon::parse($validated['check_in'])
            ->diffInDays(\Carbon\Carbon::parse($validated['check_out']));

        $totalPrice = $room->price_per_night * $nights;

        Booking::create([
            'user_id'     => auth()->id(),
            'room_id'     => $room->id,
            'check_in'    => $validated['check_in'],
            'check_out'   => $validated['check_out'],
            'guests'      => $validated['guests'],
            'total_price' => $totalPrice,
            'notes'       => $validated['notes'] ?? null,
            'status'      => 'pending',
        ]);

        return redirect()->route('bookings.index')
            ->with('success', 'Booking submitted! We will confirm your reservation shortly.');
    }
}
