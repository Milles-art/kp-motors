<?php

namespace App\Http\Controllers\Site;

use App\Models\Vehicle;
use Illuminate\View\View;

class ProjectsController
{
    public function __invoke(): View
    {
        $vehicles = Vehicle::query()->active()->orderBy('sort_order')->get();

        return view('public.projects', compact('vehicles'));
    }
}
