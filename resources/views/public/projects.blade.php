@extends('layouts.public')

@section('title', 'Projects | Kaypee Motors')
@section('description', 'Electric vehicles Kaypee Motors has built and delivered for commuters, businesses and construction sites in Tanzania.')

@section('content')
    @component('public.partials.page-hero', ['kicker' => 'Projects', 'title' => 'Built and delivered'])
        <p class="max-w-2xl text-lg text-muted-foreground sm:text-xl">From the first prototype to vehicles on the road, here is what Kaypee builds and who it builds for.</p>
    @endcomponent

    <section class="px-5 pb-20 sm:px-10">
        <div class="mx-auto grid max-w-[1600px] gap-4 md:grid-cols-3">
            @foreach ([
                ['City commuters', 'Quiet, low-cost daily driving for families and ride-hailing drivers.'],
                ['Businesses', 'Electric vans for deliveries, cargo and staff transport on fixed routes.'],
                ['Construction sites', 'Support trucks that carry tools and materials without fuel runs.'],
            ] as [$title, $body])
                <div class="rounded-3xl bg-card p-7 ring-1 ring-border">
                    <p class="font-mono text-sm text-muted-foreground">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</p>
                    <h2 class="mt-4 font-display text-3xl uppercase">{{ $title }}</h2>
                    <p class="mt-2 text-muted-foreground">{{ $body }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <section aria-label="Projects" class="bg-[#0f1f17] px-5 py-28 text-white sm:px-10">
        <div class="mx-auto max-w-[1600px]">
            <div class="flex flex-col justify-between gap-6 sm:flex-row sm:items-end">
                <div>
                    <p class="text-xs font-bold tracking-[0.25em] uppercase opacity-60">The work</p>
                    <h2 class="mt-2 font-display text-5xl leading-none uppercase sm:text-7xl">Latest <span class="text-[#d7f75b]">projects</span></h2>
                </div>
                <p class="max-w-sm opacity-70">Vehicles built and delivered for city commuters, businesses and construction sites.</p>
            </div>
            <div class="mt-14 grid gap-5 sm:grid-cols-2">
                @foreach ($vehicles as $vehicle)
                    <a href="{{ route('public.vehicles.show', $vehicle) }}" class="group relative block overflow-hidden rounded-[2rem] bg-white">
                        <div class="aspect-[3/2] overflow-hidden p-6">
                            <img src="{{ $vehicle->image }}" alt="{{ $vehicle->name }}" class="size-full object-contain transition-transform duration-700 group-hover:scale-105"/>
                        </div>
                        <div class="flex items-center justify-between gap-4 px-6 pb-6 text-[#0f1f17]">
                            <div class="min-w-0">
                                <p class="text-xs font-bold tracking-[0.2em] uppercase opacity-60">{{ $vehicle->kicker }} / {{ ucfirst($vehicle->category) }}</p>
                                <h3 class="truncate font-display text-3xl uppercase sm:text-4xl">{{ $vehicle->name }}</h3>
                            </div>
                            <span class="grid size-11 shrink-0 place-items-center rounded-full bg-[#0f1f17] text-white transition-transform group-hover:rotate-45">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-up-right size-5" aria-hidden="true"><path d="M7 7h10v10"/><path d="M7 17 17 7"/></svg>
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <section class="px-5 py-20 sm:px-10">
        <div class="relative mx-auto max-w-[1600px] overflow-hidden rounded-[2rem]">
            <img src="/images/site/road.jpg" alt="Kaypee van on a coastal road" class="h-[420px] w-full object-cover"/>
            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent"></div>
            <div class="absolute inset-x-0 bottom-0 flex flex-col gap-5 p-8 text-white sm:flex-row sm:items-end sm:justify-between sm:p-12">
                <h2 class="max-w-xl font-display text-4xl leading-[0.9] uppercase sm:text-6xl">Need vehicles for your fleet?</h2>
                <a href="{{ route('public.contact') }}" class="inline-flex w-fit items-center gap-2 rounded-full bg-[#d7f75b] px-6 py-3.5 text-sm font-bold tracking-wider text-[#0f1f17] uppercase transition-transform hover:-translate-y-0.5">
                    Talk to our team
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                </a>
            </div>
        </div>
    </section>
@endsection
