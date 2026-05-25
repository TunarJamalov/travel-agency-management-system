<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookingRequest;
use App\Models\Booking;
use App\Models\Customer;
use App\Models\TourPackage;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(): View
    {
        return view('bookings.index', [
            'bookings' => Booking::with(['customer', 'tourPackage.destination'])->latest()->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('bookings.create', [
            'customers' => Customer::orderBy('full_name')->get(),
            'packages' => TourPackage::with('destination')->where('is_active', true)->orderBy('title')->get(),
            'statuses' => $this->statuses(),
        ]);
    }

    public function store(StoreBookingRequest $request): RedirectResponse
    {
        Booking::create($request->validated());

        return redirect()->route('bookings.index')->with('success', 'Booking created.');
    }

    public function edit(Booking $booking): View
    {
        return view('bookings.edit', [
            'booking' => $booking,
            'customers' => Customer::orderBy('full_name')->get(),
            'packages' => TourPackage::with('destination')->orderBy('title')->get(),
            'statuses' => $this->statuses(),
        ]);
    }

    public function update(StoreBookingRequest $request, Booking $booking): RedirectResponse
    {
        $booking->update($request->validated());

        return redirect()->route('bookings.index')->with('success', 'Booking updated.');
    }

    public function destroy(Booking $booking): RedirectResponse
    {
        $booking->delete();

        return redirect()->route('bookings.index')->with('success', 'Booking deleted.');
    }

    private function statuses(): array
    {
        return [
            Booking::STATUS_PENDING,
            Booking::STATUS_CONFIRMED,
            Booking::STATUS_CANCELLED,
        ];
    }
}
