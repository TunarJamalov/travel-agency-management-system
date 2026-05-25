<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DestinationController;
use App\Http\Controllers\TourPackageController;
use Illuminate\Support\Facades\Route;

Route::get('/', DashboardController::class)->name('dashboard');

Route::resource('destinations', DestinationController::class)->except('show');
Route::resource('customers', CustomerController::class)->except('show');
Route::resource('packages', TourPackageController::class)->parameters([
    'packages' => 'package',
])->except('show');
Route::resource('bookings', BookingController::class)->except('show');
