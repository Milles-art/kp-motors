<?php

namespace App\Http\Controllers\Admin;

use App\Models\Vehicle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class VehicleController
{
    public function index(): View
    {
        $vehicles = Vehicle::query()->orderBy('sort_order')->get();

        return view('admin.vehicles.index', compact('vehicles'));
    }

    public function create(): View
    {
        return view('admin.vehicles.form', ['vehicle' => new Vehicle(['is_active' => true, 'category' => 'personal'])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        if ($request->hasFile('image')) {
            $data['image'] = '/storage/'.$request->file('image')->store('vehicles', 'public');
        }

        Vehicle::query()->create($data);

        return redirect()->route('admin.vehicles.index')->with('status', 'Vehicle added');
    }

    public function edit(Vehicle $vehicle): View
    {
        return view('admin.vehicles.form', compact('vehicle'));
    }

    public function update(Request $request, Vehicle $vehicle): RedirectResponse
    {
        $data = $this->validated($request, $vehicle);

        if ($request->hasFile('image')) {
            $this->deleteImage($vehicle);
            $data['image'] = '/storage/'.$request->file('image')->store('vehicles', 'public');
        }

        $vehicle->update($data);

        return redirect()->route('admin.vehicles.index')->with('status', 'Vehicle saved');
    }

    public function destroy(Vehicle $vehicle): RedirectResponse
    {
        $this->deleteImage($vehicle);
        $vehicle->delete();

        return redirect()->route('admin.vehicles.index')->with('status', 'Vehicle deleted');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, ?Vehicle $vehicle = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['nullable', 'string', 'max:80', 'alpha_dash', Rule::unique('vehicles', 'slug')->ignore($vehicle?->id)],
            'kicker' => ['nullable', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:2000'],
            'long_description' => ['nullable', 'string', 'max:4000'],
            'category' => ['required', Rule::in(['personal', 'business'])],
            'price_tzs' => ['nullable', 'integer', 'min:0'],
            'panel' => ['nullable', 'string', 'max:30'],
            'panel_text' => ['nullable', 'string', 'max:30'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'highlights' => ['nullable', 'string', 'max:4000'],
            'specs' => ['nullable', 'string', 'max:8000'],
            'charging' => ['nullable', 'string', 'max:4000'],
            'points' => ['nullable', 'string', 'max:4000'],
            'use_cases' => ['nullable', 'string', 'max:4000'],
            'ownership' => ['nullable', 'string', 'max:4000'],
            'reliability' => ['nullable', 'string', 'max:4000'],
            'is_active' => ['boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['slug'] = $data['slug'] ?: Str::slug($data['name']);
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        foreach (['highlights', 'specs', 'charging'] as $pairs) {
            $data[$pairs] = $this->parsePairs($request->input($pairs));
        }

        foreach (['points', 'use_cases', 'ownership', 'reliability'] as $list) {
            $data[$list] = $this->parseList($request->input($list));
        }

        unset($data['image']);

        return $data;
    }

    /**
     * @return list<array{label: string, value: string}>
     */
    private function parsePairs(?string $text): array
    {
        return collect(preg_split('/\R/', (string) $text))
            ->map(fn (string $line) => explode(':', $line, 2))
            ->filter(fn (array $parts) => trim($parts[0]) !== '' && isset($parts[1]) && trim($parts[1]) !== '')
            ->map(fn (array $parts) => ['label' => trim($parts[0]), 'value' => trim($parts[1])])
            ->values()
            ->all();
    }

    /**
     * @return list<string>
     */
    private function parseList(?string $text): array
    {
        return collect(preg_split('/\R/', (string) $text))
            ->map(fn (string $line) => trim($line))
            ->filter()
            ->values()
            ->all();
    }

    private function deleteImage(Vehicle $vehicle): void
    {
        if ($vehicle->image && str_starts_with($vehicle->image, '/storage/')) {
            Storage::disk('public')->delete(Str::after($vehicle->image, '/storage/'));
        }
    }
}
