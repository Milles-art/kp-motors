@extends('admin.layout')

@section('title', 'Leads | Kaypee Motors')

@section('content')
    <div class="space-y-6">
        <div>
            <p class="text-xs font-bold tracking-[0.25em] text-muted-foreground uppercase">Test-drive requests</p>
            <h1 class="mt-1 font-display text-5xl leading-none uppercase">Leads</h1>
        </div>

        <div class="flex flex-wrap gap-2" role="tablist" aria-label="Filter by status">
            <a href="{{ route('admin.leads.index') }}" class="rounded-full px-4 py-2 text-xs font-bold tracking-wider uppercase transition {{ $status === null ? 'bg-primary text-primary-foreground' : 'bg-secondary hover:bg-border' }}">
                All · {{ $counts->sum() }}
            </a>
            @foreach (\App\Models\TestDrive::STATUSES as $value)
                <a href="{{ route('admin.leads.index', ['status' => $value]) }}" class="rounded-full px-4 py-2 text-xs font-bold tracking-wider uppercase transition {{ $status === $value ? 'bg-primary text-primary-foreground' : 'bg-secondary hover:bg-border' }}">
                    {{ ucfirst($value) }} · {{ $counts[$value] ?? 0 }}
                </a>
            @endforeach
        </div>

        @if ($leads->isEmpty())
            <div class="rounded-2xl border bg-card px-6 py-16 text-center">
                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mx-auto text-muted-foreground" aria-hidden="true"><polyline points="22 12 16 12 14 15 10 15 8 12 2 12"/><path d="M5.45 5.11 2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"/></svg>
                <h2 class="mt-4 font-display text-2xl uppercase">{{ $status ? 'No '.$status.' leads' : 'No leads yet' }}</h2>
                <p class="mt-1 text-muted-foreground">{{ $status ? 'Nothing in this stage right now. Try another tab.' : 'Test-drive requests from the website will appear here.' }}</p>
            </div>
        @else
            <div class="overflow-hidden rounded-2xl border bg-card">
                <table class="hidden w-full text-left text-sm md:table">
                    <thead class="border-b text-xs tracking-wider text-muted-foreground uppercase">
                        <tr>
                            <th class="px-4 py-3 font-semibold">Received</th>
                            <th class="px-4 py-3 font-semibold">Name</th>
                            <th class="px-4 py-3 font-semibold">Phone</th>
                            <th class="px-4 py-3 font-semibold">Vehicle</th>
                            <th class="px-4 py-3 font-semibold">Use</th>
                            <th class="px-4 py-3 font-semibold">Preferred</th>
                            <th class="px-4 py-3 font-semibold">Status</th>
                            <th class="px-4 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @foreach ($leads as $lead)
                            <tr class="hover:bg-muted/40">
                                <td class="px-4 py-3 whitespace-nowrap">{{ $lead->created_at->format('j M') }}</td>
                                <td class="px-4 py-3">
                                    <a class="font-semibold hover:underline" href="{{ route('admin.leads.show', $lead) }}">{{ $lead->full_name }}</a>
                                    @if ($lead->company_name)
                                        <p class="text-xs text-muted-foreground">{{ $lead->company_name }}</p>
                                    @endif
                                </td>
                                <td class="px-4 py-3"><a class="font-mono hover:underline" href="tel:{{ $lead->phone }}">{{ $lead->phone }}</a></td>
                                <td class="px-4 py-3">{{ $lead->vehicle?->name ?? '—' }}</td>
                                <td class="px-4 py-3"><span class="rounded-full bg-secondary px-2.5 py-1 text-[11px] font-bold uppercase">{{ $lead->use_type }}</span></td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    {{ $lead->preferred_date->format('j M Y') }}
                                    <span class="block text-xs text-muted-foreground">{{ strtok(config('site.test_drive.time_slots')[$lead->time_slot] ?? $lead->time_slot, ' (') }}</span>
                                </td>
                                <td class="px-4 py-3">@include('admin.partials.status-pill', ['status' => $lead->status])</td>
                                <td class="px-4 py-3 text-right">
                                    <a href="{{ route('admin.leads.show', $lead) }}" aria-label="Open {{ $lead->full_name }}" class="inline-grid size-8 place-items-center rounded-full bg-secondary hover:bg-border">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-up-right" aria-hidden="true"><path d="M7 7h10v10"/><path d="M7 17 17 7"/></svg>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="divide-y md:hidden">
                    @foreach ($leads as $lead)
                        <div class="space-y-2 p-4">
                            <div class="flex items-start justify-between gap-3">
                                <a class="font-semibold" href="{{ route('admin.leads.show', $lead) }}">{{ $lead->full_name }}</a>
                                @include('admin.partials.status-pill', ['status' => $lead->status])
                            </div>
                            <p class="text-sm text-muted-foreground">{{ $lead->vehicle?->name ?? '—' }} · {{ $lead->preferred_date->format('j M') }}, {{ strtok(config('site.test_drive.time_slots')[$lead->time_slot] ?? $lead->time_slot, ' (') }}</p>
                            <div class="flex items-center justify-between text-sm">
                                <a class="font-mono" href="tel:{{ $lead->phone }}">{{ $lead->phone }}</a>
                                <span class="rounded-full bg-secondary px-2.5 py-1 text-[11px] font-bold uppercase">{{ $lead->use_type }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div>{{ $leads->links() }}</div>
        @endif
    </div>
@endsection
