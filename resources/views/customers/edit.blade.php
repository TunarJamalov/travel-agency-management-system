@extends('layouts.app')

@section('content')
    <div class="page-title">
        <h1>Edit Customer</h1>
        <a href="{{ route('customers.index') }}">Back</a>
    </div>

    <form class="form-card" method="POST" action="{{ route('customers.update', $customer) }}">
        @method('PUT')
        @include('customers.form')
    </form>
@endsection
