@extends('admin.layout')

@section('title', ($vehicle->exists ? 'Edit' : 'New').' vehicle | Kaypee Motors')

@section('content')
    @php
        $pairsText = fn ($items) => collect($items ?? [])->map(fn ($item) => $item['label'].': '.$item['value'])->implode("\n");
        $listText = fn ($items) => implode("\n", $items ?? []);
        $field = 'mt-1 w-full rounded-xl border border-input bg-background px-4 py-2.5 text-sm focus:border-ring focus:ring-2 focus:ring-ring/40 focus:outline-none';
        $label = 'block text-sm font-semibold';
    @endphp

    <div class="mx-auto max-w-[900px] space-y-6">
        <a href="{{ route('admin.vehicles.index') }}" class="inline-flex items-center gap-2 text-sm font-bold tracking-wider uppercase hover:underline">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-left" aria-hidden="true"><path d="m12 19-7-7 7-7"/><path d="M19 12H5"/></svg>
            All vehicles
        </a>

        <h1 class="font-display text-5xl leading-none uppercase">{{ $vehicle->exists ? 'Edit '.$vehicle->name : 'New vehicle' }}</h1>

        <form method="POST" action="{{ $vehicle->exists ? route('admin.vehicles.update', $vehicle) : route('admin.vehicles.store') }}" enctype="multipart/form-data" class="space-y-8">
            @csrf
            @if ($vehicle->exists)
                @method('PUT')
            @endif

            <section class="space-y-5 rounded-2xl border bg-card p-6">
                <h2 class="font-display text-2xl uppercase">Basics</h2>
                <div class="grid gap-4 sm:grid-cols-2">
                    <label class="{{ $label }}">Name
                        <input name="name" value="{{ old('name', $vehicle->name) }}" required maxlength="120" class="{{ $field }}">
                        @error('name') <span class="text-sm text-destructive">{{ $message }}</span> @enderror
                    </label>
                    <label class="{{ $label }}">Slug (URL)
                        <input name="slug" value="{{ old('slug', $vehicle->slug) }}" maxlength="80" placeholder="a72" class="{{ $field }}">
                        @error('slug') <span class="text-sm text-destructive">{{ $message }}</span> @enderror
                    </label>
                    <label class="{{ $label }}">Kicker
                        <input name="kicker" value="{{ old('kicker', $vehicle->kicker) }}" maxlength="120" placeholder="City ready" class="{{ $field }}">
                    </label>
                    <label class="{{ $label }}">Category
                        <select name="category" class="{{ $field }}">
                            <option value="personal" @selected(old('category', $vehicle->category) === 'personal')>Personal</option>
                            <option value="business" @selected(old('category', $vehicle->category) === 'business')>Business</option>
                        </select>
                    </label>
                    <label class="{{ $label }}">Price in TZS (empty = “Price on request”)
                        <input name="price_tzs" type="number" min="0" value="{{ old('price_tzs', $vehicle->price_tzs) }}" class="{{ $field }}">
                    </label>
                    <div class="grid grid-cols-2 gap-4">
                        <label class="{{ $label }}">Sort order
                            <input name="sort_order" type="number" min="0" value="{{ old('sort_order', $vehicle->sort_order ?? 0) }}" class="{{ $field }}">
                        </label>
                        <label class="{{ $label }}">Visible
                            <span class="mt-3 flex items-center gap-2">
                                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $vehicle->is_active)) class="size-5 rounded border-input">
                                <span class="text-sm font-normal text-muted-foreground">Show on the site</span>
                            </span>
                        </label>
                    </div>
                </div>
            </section>

            <section class="space-y-5 rounded-2xl border bg-card p-6">
                <h2 class="font-display text-2xl uppercase">Story</h2>
                <label class="{{ $label }}">Short description
                    <textarea name="description" rows="2" maxlength="2000" class="{{ $field }}">{{ old('description', $vehicle->description) }}</textarea>
                </label>
                <label class="{{ $label }}">Long description
                    <textarea name="long_description" rows="3" maxlength="4000" class="{{ $field }}">{{ old('long_description', $vehicle->long_description) }}</textarea>
                </label>
            </section>

            <section class="space-y-5 rounded-2xl border bg-card p-6">
                <h2 class="font-display text-2xl uppercase">Look</h2>
                <div class="flex flex-wrap items-center gap-5">
                    @if ($vehicle->image)
                        <img src="{{ $vehicle->image }}" alt="" class="h-24 w-40 rounded-xl object-contain ring-1 ring-border" style="background: {{ $vehicle->panel ?: '#fff' }}">
                    @endif
                    <label class="{{ $label }}">Photo (JPG, PNG, WebP under 5 MB)
                        <input name="image" type="file" accept="image/*" class="mt-1 block text-sm">
                        @error('image') <span class="text-sm text-destructive">{{ $message }}</span> @enderror
                    </label>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <label class="{{ $label }}">Panel colour
                        <input name="panel" type="color" value="{{ old('panel', $vehicle->panel ?: '#d7f75b') }}" class="mt-1 h-11 w-full rounded-xl border border-input bg-background px-1">
                    </label>
                    <label class="{{ $label }}">Panel text colour
                        <input name="panel_text" type="color" value="{{ old('panel_text', $vehicle->panel_text ?: '#0f1f17') }}" class="mt-1 h-11 w-full rounded-xl border border-input bg-background px-1">
                    </label>
                </div>
            </section>

            <section class="space-y-5 rounded-2xl border bg-card p-6">
                <h2 class="font-display text-2xl uppercase">Details</h2>
                <p class="-mt-3 text-sm text-muted-foreground">One entry per line, as <code>Label: Value</code>.</p>
                <label class="{{ $label }}">Highlights (Range, Seats, Top speed…)
                    <textarea name="highlights" rows="3" class="{{ $field }} font-mono text-xs">{{ old('highlights', $pairsText($vehicle->highlights)) }}</textarea>
                </label>
                <label class="{{ $label }}">Specifications
                    <textarea name="specs" rows="5" class="{{ $field }} font-mono text-xs">{{ old('specs', $pairsText($vehicle->specs)) }}</textarea>
                </label>
                <label class="{{ $label }}">Charging
                    <textarea name="charging" rows="3" class="{{ $field }} font-mono text-xs">{{ old('charging', $pairsText($vehicle->charging)) }}</textarea>
                </label>
            </section>

            <section class="space-y-5 rounded-2xl border bg-card p-6">
                <h2 class="font-display text-2xl uppercase">Lists</h2>
                <p class="-mt-3 text-sm text-muted-foreground">One entry per line.</p>
                <div class="grid gap-4 sm:grid-cols-2">
                    <label class="{{ $label }}">Selling points (lineup panel)
                        <textarea name="points" rows="4" class="{{ $field }}">{{ old('points', $listText($vehicle->points)) }}</textarea>
                    </label>
                    <label class="{{ $label }}">Use cases
                        <textarea name="use_cases" rows="4" class="{{ $field }}">{{ old('use_cases', $listText($vehicle->use_cases)) }}</textarea>
                    </label>
                    <label class="{{ $label }}">Ownership
                        <textarea name="ownership" rows="4" class="{{ $field }}">{{ old('ownership', $listText($vehicle->ownership)) }}</textarea>
                    </label>
                    <label class="{{ $label }}">Reliability
                        <textarea name="reliability" rows="4" class="{{ $field }}">{{ old('reliability', $listText($vehicle->reliability)) }}</textarea>
                    </label>
                </div>
            </section>

            <div class="flex items-center justify-end gap-3">
                <a href="{{ route('admin.vehicles.index') }}" class="rounded-full px-4 py-2.5 text-xs font-bold tracking-wider uppercase hover:bg-secondary">Cancel</a>
                <button type="submit" class="rounded-full bg-accent px-6 py-2.5 text-xs font-bold tracking-wider text-accent-foreground uppercase">{{ $vehicle->exists ? 'Save changes' : 'Add vehicle' }}</button>
            </div>
        </form>
    </div>
@endsection
