<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Customer;
use App\Models\Destination;
use App\Models\TourPackage;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('dashboard', [
            'destinationsCount' => Destination::count(),
            'packagesCount' => TourPackage::count(),
            'customersCount' => Customer::count(),
            'pendingBookingsCount' => Booking::where('status', Booking::STATUS_PENDING)->count(),
            'latestBookings' => Booking::with(['customer', 'tourPackage.destination'])
                ->latest()
                ->take(5)
                ->get(),
        ]);
    }
}
