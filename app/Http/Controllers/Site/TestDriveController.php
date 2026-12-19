<?php

namespace App\Http\Controllers\Site;

use App\Models\TestDrive;
use App\Models\Vehicle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TestDriveController
{
    public function create(Request $request): View
    {
        $vehicles = Vehicle::query()->active()->orderBy('sort_order')->get();
        $initialVehicle = $vehicles->firstWhere('slug', $request->query('vehicle'));
        $booked = session('booked_id')
            ? TestDrive::query()->with('vehicle')->find(session('booked_id'))
            : null;

        return view('public.test-drive.index', compact('vehicles', 'initialVehicle', 'booked'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge([
            'phone' => preg_replace('/[\s\-().]/', '', (string) $request->input('phone')),
        ]);

        $isBusiness = $request->input('use_type') === 'business';

        $validated = $request->validate([
            'vehicle' => ['required', 'string'],
            'use_type' => ['required', Rule::in(['personal', 'business'])],
            'timeline' => ['required', Rule::in(TestDrive::TIMELINES)],
            'company_name' => [$isBusiness ? 'required' : 'nullable', 'string', 'min:2', 'max:120'],
            'fleet_size' => [$isBusiness ? 'required' : 'nullable', Rule::in(TestDrive::FLEET_SIZES)],
            'business_use' => ['nullable', 'string', 'max:500'],
            'preferred_date' => ['required', 'date_format:Y-m-d'],
            'time_slot' => ['required', Rule::in(TestDrive::TIME_SLOTS)],
            'full_name' => ['required', 'string', 'min:2', 'max:100'],
            'phone' => ['required', 'regex:/^\+?\d{9,15}$/'],
            'email' => ['nullable', 'email', 'max:200'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'website' => ['prohibited'],
        ], [
            'vehicle.required' => 'Choose a vehicle',
            'use_type.required' => 'Choose personal or business',
            'timeline.required' => 'Tell us when you plan to buy',
            'company_name.required' => 'Enter your company name',
            'fleet_size.required' => 'Choose a fleet size',
            'preferred_date.required' => 'Pick a date',
            'preferred_date.date_format' => 'Pick a date',
            'time_slot.required' => 'Pick a time',
            'full_name.required' => 'Enter your full name',
            'full_name.min' => 'Enter your full name',
            'phone.required' => 'Enter a valid phone number',
            'phone.regex' => 'Enter a valid phone number',
            'email.email' => 'Enter a valid email',
        ]);

        $vehicle = Vehicle::query()->active()->where('slug', $validated['vehicle'])->first();
        if (! $vehicle) {
            throw ValidationException::withMessages(['vehicle' => 'Choose a vehicle']);
        }

        $date = now()->parse($validated['preferred_date'])->startOfDay();
        if ($date->lt(now()->startOfDay()) || $date->gt(now()->addDays(90)->endOfDay())) {
            throw ValidationException::withMessages(['preferred_date' => 'Pick a date within the next 90 days']);
        }

        $recentRequests = TestDrive::query()
            ->where('phone', $validated['phone'])
            ->where('created_at', '>=', now()->subDay())
            ->count();
        if ($recentRequests >= 3) {
            throw ValidationException::withMessages(['phone' => 'We already have your requests. Our team will call you soon.']);
        }

        $testDrive = TestDrive::query()->create([
            'vehicle_id' => $vehicle->id,
            'use_type' => $validated['use_type'],
            'timeline' => $validated['timeline'],
            'company_name' => $isBusiness ? $validated['company_name'] : null,
            'fleet_size' => $isBusiness ? $validated['fleet_size'] : null,
            'business_use' => $isBusiness ? ($validated['business_use'] ?? null) : null,
            'preferred_date' => $validated['preferred_date'],
            'time_slot' => $validated['time_slot'],
            'full_name' => $validated['full_name'],
            'phone' => $validated['phone'],
            'email' => $validated['email'] ?? null,
            'notes' => $validated['notes'] ?? null,
            'status' => 'new',
        ]);

        return redirect()
            ->route('public.testDrive')
            ->with('booked_id', $testDrive->id);
    }
}
