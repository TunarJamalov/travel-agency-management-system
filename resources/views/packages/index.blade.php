@extends('layouts.app')

@section('content')
    <div class="page-title">
        <div>
            <h1>Tour Packages</h1>
            <p class="muted">Manage agency tour offers and availability.</p>
        </div>
        <a class="button" href="{{ route('packages.create') }}">Add Package</a>
    </div>

    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Destination</th>
                    <th>Price</th>
                    <th>Duration</th>
                    <th>Seats</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($packages as $package)
                    <tr>
                        <td>{{ $package->title }}</td>
                        <td>{{ $package->destination->name }}</td>
                        <td>{{ number_format($package->price, 2) }} AZN</td>
                        <td>{{ $package->duration_days }} days</td>
                        <td>{{ $package->available_seats }}</td>
                        <td>
                            <a href="{{ route('packages.edit', $package) }}">Edit</a>
                            <form class="inline-form" method="POST" action="{{ route('packages.destroy', $package) }}">
                                @csrf
                                @method('DELETE')
                                <button class="button danger" type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">No packages found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
