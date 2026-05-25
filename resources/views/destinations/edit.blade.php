@extends('layouts.app')

@section('content')
    <div class="page-title">
        <h1>Edit Destination</h1>
        <a href="{{ route('destinations.index') }}">Back</a>
    </div>

    <form class="form-card" method="POST" action="{{ route('destinations.update', $destination) }}">
        @method('PUT')
        @include('destinations.form')
    </form>
@endsection
