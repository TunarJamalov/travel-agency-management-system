@extends('layouts.app')

@section('content')
    <div class="page-title">
        <div>
            <h1>Destinations</h1>
            <p class="muted">Manage countries and cities offered by the agency.</p>
        </div>
        <a class="button" href="{{ route('destinations.create') }}">Add Destination</a>
    </div>

    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Country</th>
                    <th>City</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($destinations as $destination)
                    <tr>
                        <td>{{ $destination->name }}</td>
                        <td>{{ $destination->country }}</td>
                        <td>{{ $destination->city ?? '-' }}</td>
                        <td>{{ $destination->is_active ? 'Active' : 'Inactive' }}</td>
                        <td>
                            <a href="{{ route('destinations.edit', $destination) }}">Edit</a>
                            <form class="inline-form" method="POST" action="{{ route('destinations.destroy', $destination) }}">
                                @csrf
                                @method('DELETE')
                                <button class="button danger" type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">No destinations found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
