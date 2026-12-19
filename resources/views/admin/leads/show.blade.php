@extends('admin.layout')

@section('title', 'Lead | Kaypee Motors')

@section('content')
    @php
        $timelines = config('site.test_drive.timelines');
        $slots = config('site.test_drive.time_slots');
        $fleets = config('site.test_drive.fleet_sizes');
        $rows = array_filter([
            'Vehicle' => $lead->vehicle?->name,
            'Use' => ucfirst($lead->use_type),
            'Buying timeline' => $timelines[$lead->timeline] ?? null,
            'Preferred day' => $lead->preferred_date->format('j M Y'),
            'Preferred time' => $slots[$lead->time_slot] ?? $lead->time_slot,
            'Company' => $lead->company_name,
            'Fleet size' => $lead->fleet_size ? ($fleets[$lead->fleet_size] ?? $lead->fleet_size) : null,
            'Business use' => $lead->business_use,
            'Received' => $lead->created_at->toDayDateTimeString(),
        ], fn ($value) => $value !== null && $value !== '');
    @endphp

    <div class="mx-auto max-w-[1100px] space-y-6">
        <a href="{{ route('admin.leads.index') }}" class="inline-flex items-center gap-2 text-sm font-bold tracking-wider uppercase hover:underline">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-left" aria-hidden="true"><path d="m12 19-7-7 7-7"/><path d="M19 12H5"/></svg>
            All leads
        </a>

        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                @include('admin.partials.status-pill', ['status' => $lead->status])
                <h1 class="mt-2 font-display text-5xl leading-none uppercase sm:text-6xl">{{ $lead->full_name }}</h1>
            </div>
            <form method="POST" action="{{ route('admin.leads.status', $lead) }}" class="flex items-end gap-2">
                @csrf
                @method('PATCH')
                <label class="text-xs font-bold tracking-wider text-muted-foreground uppercase">Follow-up status
                    <select name="status" class="mt-1 block rounded-xl border border-input bg-background px-3 py-2 text-sm font-medium text-foreground">
                        @foreach (\App\Models\TestDrive::STATUSES as $status)
                            <option value="{{ $status }}" @selected($lead->status === $status)>{{ ucfirst($status) }}</option>
                        @endforeach
                    </select>
                </label>
                <button type="submit" class="rounded-full bg-primary px-4 py-2.5 text-xs font-bold tracking-wider text-primary-foreground uppercase">Update</button>
            </form>
        </div>

        <div class="flex flex-wrap gap-2 text-sm">
            <a class="rounded-full bg-accent px-4 py-1.5 font-semibold" href="tel:{{ $lead->phone }}">{{ $lead->phone }}</a>
            @if ($lead->email)
                <a class="rounded-full bg-secondary px-4 py-1.5 font-semibold hover:bg-border" href="mailto:{{ $lead->email }}">{{ $lead->email }}</a>
            @endif
        </div>

        <div class="grid gap-6 lg:grid-cols-[1fr_400px]">
            <div class="rounded-2xl border bg-card p-6">
                <h2 class="font-display text-2xl uppercase">Request</h2>
                <dl class="mt-4 space-y-0 divide-y">
                    @foreach ($rows as $label => $value)
                        <div class="flex justify-between gap-4 py-3 text-sm">
                            <dt class="text-muted-foreground">{{ $label }}</dt>
                            <dd class="text-right font-semibold">{{ $value }}</dd>
                        </div>
                    @endforeach
                </dl>
                @if ($lead->notes)
                    <div class="mt-4 rounded-xl bg-secondary p-4">
                        <p class="text-xs font-bold tracking-wider text-muted-foreground uppercase">From the customer</p>
                        <p class="mt-2 text-sm whitespace-pre-line">{{ $lead->notes }}</p>
                    </div>
                @endif
            </div>

            <div class="rounded-2xl border bg-card p-6">
                <h2 class="font-display text-2xl uppercase">Follow-up notes</h2>
                <form method="POST" action="{{ route('admin.leads.notes.store', $lead) }}" class="mt-4 space-y-2">
                    @csrf
                    <label for="note-body" class="sr-only">Add a note</label>
                    <textarea id="note-body" name="body" rows="3" maxlength="2000" placeholder="Called back, prefers a Saturday morning drive..." class="w-full rounded-xl border border-input bg-background px-3 py-2 text-sm">{{ old('body') }}</textarea>
                    @error('body') <p class="text-sm font-medium text-destructive">{{ $message }}</p> @enderror
                    <button type="submit" class="rounded-full bg-accent px-5 py-2.5 text-xs font-bold tracking-wider text-accent-foreground uppercase">Add note</button>
                </form>

                <div class="mt-6 space-y-4 border-t pt-4">
                    @forelse ($lead->leadNotes as $note)
                        <div class="flex gap-3">
                            <span class="mt-0.5 grid size-7 shrink-0 place-items-center rounded-full bg-secondary">
                                @if ($note->kind === 'status_change')
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-refresh-cw" aria-hidden="true"><path d="M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8"/><path d="M21 3v5h-5"/><path d="M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.74-2.74L3 16"/><path d="M8 16H3v5"/></svg>
                                @else
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-message-square" aria-hidden="true"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                                @endif
                            </span>
                            <div class="min-w-0">
                                <p class="text-xs text-muted-foreground">{{ $note->user?->name ?? $note->user?->email ?? 'Staff' }} · {{ $note->created_at->toDayDateTimeString() }}</p>
                                <p class="text-sm whitespace-pre-line {{ $note->kind === 'status_change' ? 'text-muted-foreground italic' : '' }}">{{ $note->body }}</p>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-muted-foreground">No notes yet. Log calls and next steps here.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
