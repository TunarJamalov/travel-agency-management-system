<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTourPackageRequest;
use App\Models\Destination;
use App\Models\TourPackage;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TourPackageController extends Controller
{
    public function index(): View
    {
        return view('packages.index', [
            'packages' => TourPackage::with('destination')->latest()->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('packages.create', [
            'destinations' => Destination::orderBy('name')->get(),
        ]);
    }

    public function store(StoreTourPackageRequest $request): RedirectResponse
    {
        TourPackage::create($this->payload($request));

        return redirect()->route('packages.index')->with('success', 'Tour package created.');
    }

    public function edit(TourPackage $package): View
    {
        return view('packages.edit', [
            'package' => $package,
            'destinations' => Destination::orderBy('name')->get(),
        ]);
    }

    public function update(StoreTourPackageRequest $request, TourPackage $package): RedirectResponse
    {
        $package->update($this->payload($request));

        return redirect()->route('packages.index')->with('success', 'Tour package updated.');
    }

    public function destroy(TourPackage $package): RedirectResponse
    {
        $package->delete();

        return redirect()->route('packages.index')->with('success', 'Tour package deleted.');
    }

    private function payload(StoreTourPackageRequest $request): array
    {
        return array_merge($request->validated(), [
            'is_active' => $request->boolean('is_active'),
        ]);
    }
}
