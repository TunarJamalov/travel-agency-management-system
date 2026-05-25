@extends('layouts.app')

@section('content')
    <div class="page-title">
        <div>
            <h1>Dashboard</h1>
            <p class="muted">Quick overview of agency operations.</p>
        </div>
    </div>

    <section class="grid">
        <article class="card">
            <div class="metric">{{ $destinationsCount }}</div>
            <p class="muted">Destinations</p>
        </article>
        <article class="card">
            <div class="metric">{{ $packagesCount }}</div>
            <p class="muted">Tour packages</p>
        </article>
        <article class="card">
            <div class="metric">{{ $customersCount }}</div>
            <p class="muted">Customers</p>
        </article>
        <article class="card">
            <div class="metric">{{ $pendingBookingsCount }}</div>
            <p class="muted">Pending bookings</p>
        </article>
    </section>

    <section class="table-card" style="margin-top: 22px;">
        <h2>Latest Bookings</h2>
        <table>
            <thead>
                <tr>
                    <th>Customer</th>
                    <th>Package</th>
                    <th>Status</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($latestBookings as $booking)
                    <tr>
                        <td>{{ $booking->customer->full_name }}</td>
                        <td>{{ $booking->tourPackage->title }}</td>
                        <td>{{ ucfirst($booking->status) }}</td>
                        <td>{{ number_format($booking->total_price, 2) }} AZN</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">No bookings yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </section>
@endsection
