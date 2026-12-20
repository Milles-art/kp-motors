@extends('admin.layout')

@section('title', 'Vehicles | Kaypee Motors')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-xs font-bold tracking-[0.25em] text-muted-foreground uppercase">The lineup, projects and booking</p>
                <h1 class="mt-1 font-display text-5xl leading-none uppercase">Vehicles</h1>
            </div>
            <a href="{{ route('admin.vehicles.create') }}" class="inline-flex items-center gap-1.5 rounded-full bg-accent px-5 py-2.5 text-xs font-bold tracking-wider text-accent-foreground uppercase">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-plus" aria-hidden="true"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
                New vehicle
            </a>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            @foreach ($vehicles as $vehicle)
                <div class="overflow-hidden rounded-2xl border bg-card">
                    <div class="flex aspect-[16/9] items-center justify-center p-4" style="background: {{ $vehicle->panel ?: '#f4f2ea' }}">
                        @if ($vehicle->image)
                            <img src="{{ $vehicle->image }}" alt="{{ $vehicle->name }}" class="max-h-full w-full object-contain mix-blend-multiply">
                        @else
                            <span class="text-sm text-muted-foreground">No image</span>
                        @endif
                    </div>
                    <div class="flex flex-wrap items-center gap-3 p-4">
                        <div class="min-w-0 flex-1">
                            <p class="text-xs font-bold tracking-wider text-muted-foreground uppercase">{{ $vehicle->kicker }} / {{ ucfirst($vehicle->category) }}</p>
                            <a class="truncate font-display text-2xl uppercase hover:underline" href="{{ route('admin.vehicles.edit', $vehicle) }}">{{ $vehicle->name }}</a>
                        </div>
                        <span class="rounded-full px-2.5 py-1 text-[11px] font-bold uppercase {{ $vehicle->is_active ? 'bg-accent text-accent-foreground' : 'bg-secondary text-muted-foreground' }}">{{ $vehicle->is_active ? 'Live' : 'Hidden' }}</span>
                        <a href="{{ route('admin.vehicles.edit', $vehicle) }}" aria-label="Edit {{ $vehicle->name }}" class="grid size-9 place-items-center rounded-full bg-secondary hover:bg-border">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-pencil" aria-hidden="true"><path d="M21.174 6.812a1 1 0 0 0-3.986-3.987L3.842 16.174a2 2 0 0 0-.5.83l-1.321 4.352a.5.5 0 0 0 .623.622l4.353-1.32a2 2 0 0 0 .83-.497z"/></svg>
                        </a>
                        <form method="POST" action="{{ route('admin.vehicles.destroy', $vehicle) }}" onsubmit="return confirm('Delete {{ $vehicle->name }}? Its test drives and stories stay, but lose the vehicle link.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" aria-label="Delete {{ $vehicle->name }}" class="grid size-9 place-items-center rounded-full bg-secondary text-destructive hover:bg-border">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-trash-2" aria-hidden="true"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" x2="10" y1="11" y2="17"/><line x1="14" x2="14" y1="11" y2="17"/></svg>
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
