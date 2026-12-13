<?php

namespace App\Http\Controllers;

use App\Models\Location;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class LocationController extends Controller
{
    public function index()
    {
        return Inertia::render('Locations/Index', [
            'locations' => Location::latest()->get(),
        ]);
    }

    public function create()
    {
        return Inertia::render('Locations/Create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:city,building,landmark,hideout,region',
            'historical_context' => 'nullable|string',
            'description' => 'nullable|string',
        ]);

        Location::create($validated);

        return redirect('/locations');
    }

    public function show(Location $location): Response
    {
        return Inertia::render('Locations/Show', [
            'location' => $location->load(['characters' => fn ($query) => $query->orderBy('first_name')]),
        ]);
    }

    public function edit(Location $location)
    {
        return Inertia::render('Locations/Edit', ['location' => $location]);
    }

    public function update(Request $request, Location $location)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:city,building,landmark,hideout,region',
            'historical_context' => 'nullable|string',
            'description' => 'nullable|string',
        ]);

        $location->update($validated);

        return redirect('/locations');
    }

    public function destroy(Location $location)
    {
        $location->delete();

        return redirect('/locations');
    }
}
