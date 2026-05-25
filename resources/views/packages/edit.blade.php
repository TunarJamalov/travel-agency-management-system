@extends('layouts.app')

@section('content')
    <div class="page-title">
        <h1>Edit Tour Package</h1>
        <a href="{{ route('packages.index') }}">Back</a>
    </div>

    <form class="form-card" method="POST" action="{{ route('packages.update', $package) }}">
        @method('PUT')
        @include('packages.form')
    </form>
@endsection
