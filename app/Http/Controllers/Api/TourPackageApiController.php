<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TourPackage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TourPackageApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $packages = TourPackage::query()
            ->with('destination')
            ->where('is_active', true)
            ->when($request->filled('country'), function ($query) use ($request) {
                $query->whereHas('destination', function ($destinationQuery) use ($request) {
                    $destinationQuery->where('country', $request->string('country'));
                });
            })
            ->latest()
            ->paginate(10);

        return response()->json($packages);
    }

    public function show(TourPackage $tourPackage): JsonResponse
    {
        return response()->json($tourPackage->load('destination'));
    }
}
