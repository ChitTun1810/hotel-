<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Room;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_rooms'     => Room::count(),
            'available_rooms' => Room::where('is_available', true)->count(),
            'total_bookings'  => Booking::count(),
            'pending'         => Booking::where('status', 'pending')->count(),
            'confirmed'       => Booking::where('status', 'confirmed')->count(),
            'cancelled'       => Booking::where('status', 'cancelled')->count(),
            'total_revenue'   => Booking::where('status', 'confirmed')->sum('total_price'),
            'total_guests'    => User::where('is_admin', false)->count(),
        ];

        $recentBookings = Booking::with(['user', 'room'])->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentBookings'));
    }
}
