<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDestinationRequest;
use App\Models\Destination;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DestinationController extends Controller
{
    public function index(): View
    {
        return view('destinations.index', [
            'destinations' => Destination::latest()->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('destinations.create');
    }

    public function store(StoreDestinationRequest $request): RedirectResponse
    {
        Destination::create($this->payload($request));

        return redirect()->route('destinations.index')->with('success', 'Destination created.');
    }

    public function edit(Destination $destination): View
    {
        return view('destinations.edit', compact('destination'));
    }

    public function update(StoreDestinationRequest $request, Destination $destination): RedirectResponse
    {
        $destination->update($this->payload($request));

        return redirect()->route('destinations.index')->with('success', 'Destination updated.');
    }

    public function destroy(Destination $destination): RedirectResponse
    {
        $destination->delete();

        return redirect()->route('destinations.index')->with('success', 'Destination deleted.');
    }

    private function payload(StoreDestinationRequest $request): array
    {
        return array_merge($request->validated(), [
            'is_active' => $request->boolean('is_active'),
        ]);
    }
}
