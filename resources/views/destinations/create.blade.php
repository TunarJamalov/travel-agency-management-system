@extends('layouts.app')

@section('content')
    <div class="page-title">
        <h1>Add Destination</h1>
        <a href="{{ route('destinations.index') }}">Back</a>
    </div>

    <form class="form-card" method="POST" action="{{ route('destinations.store') }}">
        @include('destinations.form')
    </form>
@endsection
