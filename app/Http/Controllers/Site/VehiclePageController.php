<?php

namespace App\Http\Controllers\Site;

use App\Models\DriverStory;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VehiclePageController
{
    public function index(Request $request): View
    {
        $use = in_array($request->query('use'), ['personal', 'business'], true) ? $request->query('use') : null;

        $vehicles = Vehicle::query()
            ->active()
            ->when($use, fn ($query) => $query->where('category', $use))
            ->orderBy('sort_order')
            ->get();

        $all = Vehicle::query()->active()->orderBy('sort_order')->get();

        return view('public.vehicles.index', compact('vehicles', 'all', 'use'));
    }

    public function show(Vehicle $vehicle): View
    {
        abort_unless($vehicle->is_active, 404);

        $others = Vehicle::query()
            ->active()
            ->whereKeyNot($vehicle->getKey())
            ->orderBy('sort_order')
            ->take(3)
            ->get();

        $stories = DriverStory::query()
            ->published()
            ->with('vehicle')
            ->where('vehicle_id', $vehicle->id)
            ->take(3)
            ->get();

        return view('public.vehicles.show', compact('vehicle', 'others', 'stories'));
    }
}
