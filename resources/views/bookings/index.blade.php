@extends('layouts.app')

@section('content')
    <div class="page-title">
        <div>
            <h1>Bookings</h1>
            <p class="muted">Track customer reservations and booking statuses.</p>
        </div>
        <a class="button" href="{{ route('bookings.create') }}">Add Booking</a>
    </div>

    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th>Customer</th>
                    <th>Package</th>
                    <th>Travelers</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($bookings as $booking)
                    <tr>
                        <td>{{ $booking->customer->full_name }}</td>
                        <td>{{ $booking->tourPackage->title }}</td>
                        <td>{{ $booking->travelers_count }}</td>
                        <td>{{ number_format($booking->total_price, 2) }} AZN</td>
                        <td>{{ ucfirst($booking->status) }}</td>
                        <td>
                            <a href="{{ route('bookings.edit', $booking) }}">Edit</a>
                            <form class="inline-form" method="POST" action="{{ route('bookings.destroy', $booking) }}">
                                @csrf
                                @method('DELETE')
                                <button class="button danger" type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">No bookings found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
