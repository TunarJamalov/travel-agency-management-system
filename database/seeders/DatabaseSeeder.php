<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Customer;
use App\Models\Destination;
use App\Models\TourPackage;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $istanbul = Destination::create([
            'name' => 'Istanbul City Break',
            'country' => 'Turkey',
            'city' => 'Istanbul',
            'description' => 'Short cultural tour with hotel and city activities.',
        ]);

        $dubai = Destination::create([
            'name' => 'Dubai Holiday',
            'country' => 'United Arab Emirates',
            'city' => 'Dubai',
            'description' => 'Modern city tour with desert safari and shopping.',
        ]);

        $istanbulPackage = TourPackage::create([
            'destination_id' => $istanbul->id,
            'title' => 'Istanbul 4 Nights',
            'description' => 'Hotel, transfer, Bosphorus tour, and city guide.',
            'price' => 650,
            'duration_days' => 5,
            'available_seats' => 18,
            'starts_at' => now()->addMonth()->toDateString(),
        ]);

        TourPackage::create([
            'destination_id' => $dubai->id,
            'title' => 'Dubai 5 Nights',
            'description' => 'Hotel, transfer, desert safari, and city tour.',
            'price' => 980,
            'duration_days' => 6,
            'available_seats' => 12,
            'starts_at' => now()->addWeeks(6)->toDateString(),
        ]);

        $customer = Customer::create([
            'full_name' => 'Demo Customer',
            'email' => 'customer@example.com',
            'phone' => '+994501234567',
            'passport_number' => 'AZE123456',
        ]);

        Booking::create([
            'customer_id' => $customer->id,
            'tour_package_id' => $istanbulPackage->id,
            'travelers_count' => 2,
            'total_price' => 1300,
            'status' => Booking::STATUS_PENDING,
            'notes' => 'Demo booking for portfolio preview.',
        ]);
    }
}
