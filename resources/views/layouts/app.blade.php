<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name') }}</title>
        <link rel="stylesheet" href="{{ asset('assets/app.css') }}">
    </head>
    <body>
        <header class="header">
            <a class="brand" href="{{ route('dashboard') }}">Travel Agency Management</a>
            <nav class="nav">
                <a href="{{ route('dashboard') }}">Dashboard</a>
                <a href="{{ route('destinations.index') }}">Destinations</a>
                <a href="{{ route('customers.index') }}">Customers</a>
                <a href="{{ route('packages.index') }}">Packages</a>
                <a href="{{ route('bookings.index') }}">Bookings</a>
            </nav>
        </header>

        <main class="container">
            @if (session('success'))
                <div class="alert">{{ session('success') }}</div>
            @endif

            @yield('content')
        </main>
    </body>
</html>
