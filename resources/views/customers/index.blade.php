@extends('layouts.app')

@section('content')
    <div class="page-title">
        <div>
            <h1>Customers</h1>
            <p class="muted">Manage traveler contact and passport details.</p>
        </div>
        <a class="button" href="{{ route('customers.create') }}">Add Customer</a>
    </div>

    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Passport</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($customers as $customer)
                    <tr>
                        <td>{{ $customer->full_name }}</td>
                        <td>{{ $customer->email }}</td>
                        <td>{{ $customer->phone ?? '-' }}</td>
                        <td>{{ $customer->passport_number ?? '-' }}</td>
                        <td>
                            <a href="{{ route('customers.edit', $customer) }}">Edit</a>
                            <form class="inline-form" method="POST" action="{{ route('customers.destroy', $customer) }}">
                                @csrf
                                @method('DELETE')
                                <button class="button danger" type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">No customers found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
