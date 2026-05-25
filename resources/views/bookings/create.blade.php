@extends('layouts.app')

@section('content')
    <div class="page-title">
        <h1>Add Booking</h1>
        <a href="{{ route('bookings.index') }}">Back</a>
    </div>

    <form class="form-card" method="POST" action="{{ route('bookings.store') }}">
        @include('bookings.form')
    </form>
@endsection
