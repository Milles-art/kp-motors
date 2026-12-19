<?php

namespace App\Http\Controllers\Admin;

use App\Models\DriverStory;
use App\Models\Vehicle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class StoryController
{
    public function index(): View
    {
        $stories = DriverStory::query()->with('vehicle')->orderBy('sort_order')->get();
        $vehicles = Vehicle::query()->active()->orderBy('sort_order')->get();

        return view('admin.stories.index', compact('stories', 'vehicles'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        unset($data['photo']);

        $data['sort_order'] = (int) DriverStory::query()->max('sort_order') + 1;
        $data['published'] = false;

        if ($request->hasFile('photo')) {
            $data['photo_path'] = $request->file('photo')->store('stories', 'public');
        }

        DriverStory::query()->create($data);

        return back()->with('status', 'Story added as a draft');
    }

    public function update(Request $request, DriverStory $story): RedirectResponse
    {
        $data = $this->validated($request);
        unset($data['photo']);

        if ($request->boolean('remove_photo') && $story->photo_path) {
            Storage::disk('public')->delete($story->photo_path);
            $data['photo_path'] = null;
        }

        if ($request->hasFile('photo')) {
            if ($story->photo_path) {
                Storage::disk('public')->delete($story->photo_path);
            }
            $data['photo_path'] = $request->file('photo')->store('stories', 'public');
        }

        $story->update($data);

        return back()->with('status', 'Story saved');
    }

    public function setPublished(DriverStory $story): RedirectResponse
    {
        $story->update(['published' => ! $story->published]);

        return back()->with('status', $story->published ? 'Story is live' : 'Story hidden');
    }

    public function move(Request $request, DriverStory $story): RedirectResponse
    {
        $direction = $request->validate(['direction' => ['required', 'in:up,down']])['direction'];

        $neighbour = DriverStory::query()
            ->where('sort_order', $direction === 'up' ? '<' : '>', $story->sort_order)
            ->orderBy('sort_order', $direction === 'up' ? 'desc' : 'asc')
            ->first();

        if ($neighbour) {
            $order = $story->sort_order;
            $story->update(['sort_order' => $neighbour->sort_order]);
            $neighbour->update(['sort_order' => $order]);
        }

        return back();
    }

    public function destroy(DriverStory $story): RedirectResponse
    {
        if ($story->photo_path) {
            Storage::disk('public')->delete($story->photo_path);
        }

        $story->delete();

        return back()->with('status', 'Story deleted');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:80'],
            'role_or_company' => ['nullable', 'string', 'max:120'],
            'vehicle_id' => ['nullable', 'integer', 'exists:vehicles,id'],
            'quote' => ['required', 'string', 'min:10', 'max:280'],
            'body' => ['nullable', 'string', 'max:3000'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'name.required' => "Enter the driver's name",
            'name.min' => "Enter the driver's name",
            'name.max' => 'Keep this under 80 characters',
            'role_or_company.max' => 'Keep this under 120 characters',
            'quote.required' => 'Write a short quote',
            'quote.min' => 'Write a short quote (at least 10 characters)',
            'quote.max' => 'Keep this under 280 characters',
            'body.max' => 'Keep this under 3000 characters',
            'photo.image' => 'Photos must be images under 5 MB',
            'photo.mimes' => 'Photos must be images under 5 MB',
            'photo.max' => 'Photos must be under 5 MB',
        ]);
    }
}
