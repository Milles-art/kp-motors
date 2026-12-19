<?php

namespace App\Http\Controllers\Site;

use App\Models\DriverStory;
use App\Models\Vehicle;
use Illuminate\View\View;

class HomeController
{
    public function __invoke(): View
    {
        $vehicles = Vehicle::query()->active()->orderBy('sort_order')->get();
        $stories = DriverStory::query()->published()->with('vehicle')->take(3)->get();

        return view('public.home', compact('vehicles', 'stories'));
    }
}
