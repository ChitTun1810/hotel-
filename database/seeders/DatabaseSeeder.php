<?php

namespace Database\Seeders;

use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        User::create([
            'name'     => 'Admin',
            'email'    => 'admin@hotel.com',
            'password' => Hash::make('password'),
            'is_admin' => true,
        ]);

        // Regular user
        User::create([
            'name'     => 'John Guest',
            'email'    => 'user@hotel.com',
            'password' => Hash::make('password'),
            'is_admin' => false,
        ]);

        // Sample rooms
        $rooms = [
            [
                'name'           => 'Standard Single Room',
                'type'           => 'single',
                'description'    => 'A cozy and comfortable single room perfect for solo travelers. Equipped with a queen-size bed, flat-screen TV, and complimentary Wi-Fi.',
                'price_per_night'=> 59.00,
                'capacity'       => 1,
                'is_available'   => true,
            ],
            [
                'name'           => 'Deluxe Double Room',
                'type'           => 'double',
                'description'    => 'Spacious double room ideal for couples. Features a king-size bed, city view, mini-bar, and premium toiletries.',
                'price_per_night'=> 99.00,
                'capacity'       => 2,
                'is_available'   => true,
            ],
            [
                'name'           => 'Executive Suite',
                'type'           => 'suite',
                'description'    => 'Luxurious suite with a separate living area, panoramic views, jacuzzi, and 24-hour butler service.',
                'price_per_night'=> 249.00,
                'capacity'       => 2,
                'is_available'   => true,
            ],
            [
                'name'           => 'Deluxe King Room',
                'type'           => 'deluxe',
                'description'    => 'Premium deluxe room with extra-large king bed, rain shower, private balcony, and premium amenities.',
                'price_per_night'=> 179.00,
                'capacity'       => 3,
                'is_available'   => true,
            ],
            [
                'name'           => 'Family Double Room',
                'type'           => 'double',
                'description'    => 'Perfect for families with two double beds, a kitchenette, living area, and stunning garden views.',
                'price_per_night'=> 149.00,
                'capacity'       => 4,
                'is_available'   => true,
            ],
            [
                'name'           => 'Presidential Suite',
                'type'           => 'suite',
                'description'    => 'The pinnacle of luxury — a two-bedroom suite with a private terrace, home theatre, gourmet kitchen, and dedicated staff.',
                'price_per_night'=> 499.00,
                'capacity'       => 4,
                'is_available'   => true,
            ],
        ];

        foreach ($rooms as $room) {
            Room::create($room);
        }
    }
}
