@extends('layouts.public')

@section('title', 'Electric vehicles | Kaypee Motors')
@section('description', 'Browse the Kaypee Motors electric lineup: the KP A72, A72E, Kaypee Van and construction support truck. Specs, range, charging and test drives.')

@section('content')
    <section class="relative overflow-hidden px-5 pt-32 pb-12 sm:px-10 sm:pt-40">
        <div class="pointer-events-none absolute inset-0 grid grid-cols-4 sm:grid-cols-6" aria-hidden="true">
            @for ($i = 0; $i < 6; $i++)
                <div class="border-r border-foreground/[0.06] {{ $i >= 4 ? 'hidden sm:block' : '' }}"></div>
            @endfor
        </div>
        <div class="relative mx-auto max-w-[1600px]">
            <p class="text-xs font-bold tracking-[0.25em] uppercase">The lineup</p>
            <h1 class="mt-4 font-display text-[clamp(3.5rem,11vw,11rem)] leading-[0.85] text-balance uppercase">Electric. Local. Ready.</h1>
            <p class="mt-6 max-w-xl text-lg text-muted-foreground">Every Kaypee vehicle is designed and built in Tanzania. Pick one to see full specifications, range, charging and running costs.</p>
        </div>
    </section>

    <section class="px-5 pb-24 sm:px-10">
        <div class="mx-auto max-w-[1600px]">
            <div class="mb-8 flex flex-wrap gap-2" role="tablist" aria-label="Filter vehicles">
                @foreach ([null => 'All', 'personal' => 'Personal', 'business' => 'Business'] as $value => $label)
                    @php $active = $use === $value; @endphp
                    <a href="{{ route('public.vehicles.index', $value ? ['use' => $value] : []) }}" role="tab" aria-selected="{{ $active ? 'true' : 'false' }}" class="cursor-pointer rounded-full px-5 py-2.5 text-sm font-bold tracking-wider uppercase transition-colors {{ $active ? 'bg-primary text-primary-foreground' : 'bg-secondary hover:bg-border' }}">{{ $label }}</a>
                @endforeach
            </div>

            <div class="grid gap-5 md:grid-cols-2">
                @foreach ($vehicles as $vehicle)
                    <article class="group relative flex flex-col overflow-hidden rounded-[2rem]" style="background: {{ $vehicle->panel }}; color: {{ $vehicle->panel_text }}">
                        <a href="{{ route('public.vehicles.show', $vehicle) }}" class="flex flex-1 flex-col p-6 sm:p-8">
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <p class="text-xs font-bold tracking-[0.25em] uppercase opacity-60">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }} / {{ ucfirst($vehicle->category) }}</p>
                                    <h2 class="font-display text-5xl leading-[0.9] uppercase sm:text-6xl">{{ $vehicle->name }}</h2>
                                </div>
                                <span class="grid size-12 shrink-0 place-items-center rounded-full bg-[#0f1f17] text-white transition-transform duration-300 group-hover:rotate-45">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-up-right size-5" aria-hidden="true"><path d="M7 7h10v10"/><path d="M7 17 17 7"/></svg>
                                </span>
                            </div>
                            <div class="relative my-4 flex aspect-[16/9] items-center justify-center mix-blend-multiply">
                                <img src="{{ $vehicle->image }}" alt="{{ $vehicle->name }}" loading="lazy" class="max-h-full w-full object-contain transition-transform duration-500 group-hover:scale-105"/>
                            </div>
                            <dl class="grid grid-cols-3 gap-3 border-t border-current/15 pt-4">
                                @foreach (array_slice($vehicle->highlights ?? [], 0, 3) as $highlight)
                                    <div>
                                        <dt class="text-[11px] font-bold tracking-widest uppercase opacity-60">{{ $highlight['label'] }}</dt>
                                        <dd class="mt-1 truncate font-display text-xl uppercase sm:text-2xl">{{ $highlight['value'] }}</dd>
                                    </div>
                                @endforeach
                            </dl>
                        </a>
                        <div class="flex items-center justify-between gap-3 px-6 pb-6 sm:px-8 sm:pb-8">
                            <p class="text-sm font-semibold">{{ $vehicle->price_label }}</p>
                            <a href="{{ route('public.testDrive', ['vehicle' => $vehicle->slug]) }}" class="rounded-full bg-[#0f1f17] px-5 py-2.5 text-xs font-bold tracking-wider text-white uppercase transition-transform hover:-translate-y-0.5">Book a test drive</a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="px-5 pb-24 sm:px-10">
        <div class="mx-auto max-w-[1600px]">
            <p class="text-xs font-bold tracking-[0.25em] text-muted-foreground uppercase">Side by side</p>
            <h2 class="mt-2 font-display text-4xl leading-none uppercase sm:text-6xl">Compare the lineup</h2>
            <div class="mt-8 overflow-x-auto rounded-3xl bg-card ring-1 ring-border">
                <table class="w-full min-w-[760px] text-left text-sm">
                    <thead>
                        <tr class="border-b">
                            <th class="p-5"></th>
                            @foreach ($all as $vehicle)
                                <th class="p-5 align-bottom">
                                    <a class="font-display text-2xl uppercase hover:underline" href="{{ route('public.vehicles.show', $vehicle) }}">{{ $vehicle->name }}</a>
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="border-b last:border-0">
                            <th scope="row" class="p-5 font-medium text-muted-foreground">Use</th>
                            @foreach ($all as $vehicle)
                                <td class="p-5 font-semibold">{{ ucfirst($vehicle->category) }}</td>
                            @endforeach
                        </tr>
                        @foreach (['Body', 'Seats', 'Range', 'Top speed', 'Payload'] as $label)
                            <tr class="border-b last:border-0">
                                <th scope="row" class="p-5 font-medium text-muted-foreground">{{ $label }}</th>
                                @foreach ($all as $vehicle)
                                    @php
                                        $entry = collect($vehicle->specs ?? [])->firstWhere('label', $label);
                                    @endphp
                                    <td class="p-5 font-semibold">{{ $entry['value'] ?? '—' }}</td>
                                @endforeach
                            </tr>
                        @endforeach
                        <tr class="border-b last:border-0">
                            <th scope="row" class="p-5 font-medium text-muted-foreground">Fast charge</th>
                            @foreach ($all as $vehicle)
                                @php
                                    $entry = collect($vehicle->charging ?? [])->firstWhere('label', 'Fast charge');
                                @endphp
                                <td class="p-5 font-semibold">{{ $entry['value'] ?? '—' }}</td>
                            @endforeach
                        </tr>
                        <tr class="border-b last:border-0">
                            <th scope="row" class="p-5 font-medium text-muted-foreground">Price</th>
                            @foreach ($all as $vehicle)
                                <td class="p-5 font-semibold">{{ $vehicle->price_label }}</td>
                            @endforeach
                        </tr>
                    </tbody>
                </table>
            </div>
            <p class="mt-4 text-xs text-muted-foreground">Specifications are indicative and may change. Contact us for confirmed figures and pricing.</p>
        </div>
    </section>
@endsection
