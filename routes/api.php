<?php

use App\Http\Controllers\Api\TourPackageApiController;
use Illuminate\Support\Facades\Route;

Route::get('/packages', [TourPackageApiController::class, 'index']);
Route::get('/packages/{tourPackage}', [TourPackageApiController::class, 'show']);
