@extends('layouts.public')

@section('title', $vehicle->name.' | Kaypee Motors')
@section('description', $vehicle->long_description ?: $vehicle->description)
@if ($vehicle->image)
    @section('og-image', url($vehicle->image))
@endif

@section('content')
    @php
        $next = $others->first(fn ($v) => $v->sort_order > $vehicle->sort_order) ?? $others->first();
        $spec = fn ($label) => collect($vehicle->specs ?? [])->firstWhere('label', $label)['value'] ?? null;
    @endphp

    <section class="relative overflow-hidden px-5 pt-28 pb-10 sm:px-10" style="background: {{ $vehicle->panel }}; color: {{ $vehicle->panel_text }}">
        <div class="mx-auto max-w-[1600px]">
            <a href="{{ route('public.vehicles.index') }}" class="inline-flex items-center gap-2 text-sm font-bold tracking-wider uppercase opacity-70 hover:opacity-100">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-left" aria-hidden="true"><path d="m12 19-7-7 7-7"/><path d="M19 12H5"/></svg>
                All vehicles
            </a>
            <h1 class="mt-4 font-display text-[clamp(4rem,15vw,15rem)] leading-[0.8] uppercase">{{ $vehicle->name }}</h1>
            <div class="relative -mt-[4vw] mix-blend-multiply">
                <img src="{{ $vehicle->image }}" alt="{{ $vehicle->name }}" class="mx-auto max-h-[55vh] w-full object-contain"/>
            </div>
            <div class="grid gap-6 md:grid-cols-[1.2fr_1fr] md:items-end">
                <div>
                    <p class="text-xs font-bold tracking-[0.25em] uppercase opacity-60">{{ $vehicle->kicker }} / {{ ucfirst($vehicle->category) }} use</p>
                    <p class="mt-2 max-w-xl text-lg">{{ $vehicle->long_description }}</p>
                </div>
                <div class="grid grid-cols-3 gap-3">
                    @foreach ($vehicle->highlights ?? [] as $highlight)
                        <div class="rounded-2xl bg-white/60 p-4 backdrop-blur">
                            <p class="text-[11px] font-bold tracking-widest uppercase opacity-60">{{ $highlight['label'] }}</p>
                            <p class="mt-1 font-display text-xl leading-tight uppercase sm:text-2xl">{{ $highlight['value'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="mt-8 flex flex-wrap items-center justify-between gap-4 border-t border-current/15 pt-6">
                <p class="font-display text-3xl uppercase">{{ $vehicle->price_label }}</p>
                <a href="{{ route('public.testDrive', ['vehicle' => $vehicle->slug]) }}" class="rounded-full bg-[#0f1f17] px-6 py-3.5 text-sm font-bold tracking-wider text-white uppercase transition-transform hover:-translate-y-0.5">Book a test drive</a>
            </div>
        </div>
    </section>

    <div class="px-5 sm:px-10">
        <div class="mx-auto max-w-[1600px]">
            <section class="grid gap-6 border-t border-border py-12 md:grid-cols-[1fr_2fr] md:gap-12">
                <div>
                    <p class="text-xs font-bold tracking-[0.25em] text-muted-foreground uppercase">01 / Specifications</p>
                    <h2 class="mt-2 font-display text-4xl leading-none uppercase sm:text-5xl">The numbers</h2>
                </div>
                <div class="min-w-0">
                    <dl class="divide-y divide-border rounded-2xl bg-card ring-1 ring-border">
                        @foreach ($vehicle->specs ?? [] as $entry)
                            <div class="flex flex-col gap-1 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                                <dt class="text-sm text-muted-foreground">{{ $entry['label'] }}</dt>
                                <dd class="font-semibold sm:text-right">{{ $entry['value'] }}</dd>
                            </div>
                        @endforeach
                    </dl>
                    <p class="mt-3 text-xs text-muted-foreground">Indicative figures. Confirm with our team before purchase.</p>
                </div>
            </section>

            <section class="grid gap-6 border-t border-border py-12 md:grid-cols-[1fr_2fr] md:gap-12">
                <div>
                    <p class="text-xs font-bold tracking-[0.25em] text-muted-foreground uppercase">02 / Range and charging</p>
                    <h2 class="mt-2 font-display text-4xl leading-none uppercase sm:text-5xl">Plug in, drive on</h2>
                </div>
                <div class="min-w-0">
                    <div class="mb-5 rounded-2xl bg-accent p-6 text-accent-foreground">
                        <p class="text-xs font-bold tracking-[0.25em] uppercase opacity-70">Range per charge</p>
                        <p class="mt-1 font-display text-6xl uppercase">{{ $vehicle->highlights[0]['value'] ?? '—' }}</p>
                    </div>
                    <dl class="divide-y divide-border rounded-2xl bg-card ring-1 ring-border">
                        @foreach ($vehicle->charging ?? [] as $entry)
                            <div class="flex flex-col gap-1 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                                <dt class="text-sm text-muted-foreground">{{ $entry['label'] }}</dt>
                                <dd class="font-semibold sm:text-right">{{ $entry['value'] }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </div>
            </section>

            <section class="grid gap-6 border-t border-border py-12 md:grid-cols-[1fr_2fr] md:gap-12">
                <div>
                    <p class="text-xs font-bold tracking-[0.25em] text-muted-foreground uppercase">03 / Best for</p>
                    <h2 class="mt-2 font-display text-4xl leading-none uppercase sm:text-5xl">Made for</h2>
                </div>
                <div class="flex min-w-0 flex-wrap gap-2">
                    @foreach ($vehicle->use_cases ?? [] as $useCase)
                        <span class="rounded-full bg-primary px-5 py-2.5 text-sm font-semibold text-primary-foreground">{{ $useCase }}</span>
                    @endforeach
                </div>
            </section>

            @foreach ([['04 / Ownership', 'Living with it', $vehicle->ownership], ['05 / Reliability', 'Built to last', $vehicle->reliability]] as [$label, $title, $points])
                <section class="grid gap-6 border-t border-border py-12 md:grid-cols-[1fr_2fr] md:gap-12">
                    <div>
                        <p class="text-xs font-bold tracking-[0.25em] text-muted-foreground uppercase">{{ $label }}</p>
                        <h2 class="mt-2 font-display text-4xl leading-none uppercase sm:text-5xl">{{ $title }}</h2>
                    </div>
                    <ul class="grid min-w-0 gap-3 sm:grid-cols-2">
                        @foreach ($points ?? [] as $point)
                            <li class="flex gap-4 rounded-2xl bg-secondary p-5">
                                <span class="font-display text-2xl text-muted-foreground">0{{ $loop->iteration }}</span>
                                <span class="pt-1">{{ $point }}</span>
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endforeach
        </div>
    </div>

    @if ($stories->isNotEmpty())
        <section class="px-5 pb-16 sm:px-10" aria-label="Driver stories">
            <div class="mx-auto max-w-[1600px] rounded-[2rem] bg-[#0f1f17] px-6 py-14 text-white sm:px-12 sm:py-20">
                <p class="text-xs font-bold tracking-[0.25em] text-white/60 uppercase">06 / {{ $vehicle->name }} drivers</p>
                <h2 class="mt-3 font-display text-5xl leading-[0.9] uppercase sm:text-7xl">In their <span class="text-[#d7f75b]">words</span></h2>
                <div class="mt-12 grid gap-4 md:grid-cols-2 {{ $stories->count() > 2 ? 'xl:grid-cols-3' : '' }}">
                    @foreach ($stories as $story)
                        <article class="flex min-w-0 flex-col rounded-3xl bg-white/[0.06] p-6 ring-1 ring-white/10 sm:p-8">
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="currentColor" class="size-8 text-[#d7f75b]" aria-hidden="true"><path d="M10 7H6a4 4 0 0 0-4 4v6h8v-6H6a2 2 0 0 1 2-2h2Zm12 0h-4a4 4 0 0 0-4 4v6h8v-6h-4a2 2 0 0 1 2-2h2Z"/></svg>
                            <blockquote class="mt-4 text-xl leading-snug font-medium sm:text-2xl">{{ $story->quote }}</blockquote>
                            @if ($story->body)
                                <p class="mt-2 line-clamp-3 text-white/70" data-story-body>{{ $story->body }}</p>
                                <button type="button" class="mt-2 w-fit text-sm font-bold tracking-wider text-[#d7f75b] uppercase hover:underline" data-story-toggle>Read their story</button>
                            @endif
                            <div class="mt-auto flex items-center gap-3 pt-8">
                                <span class="grid size-11 place-items-center rounded-full bg-[#d7f75b] font-display text-lg text-[#0f1f17]">{{ collect(explode(' ', $story->name))->take(2)->map(fn ($part) => mb_substr($part, 0, 1))->implode('') }}</span>
                                <div class="min-w-0">
                                    <p class="truncate font-display text-xl tracking-wide uppercase">{{ $story->name }}</p>
                                    @if ($story->role_or_company)
                                        <p class="truncate text-sm text-white/60">{{ $story->role_or_company }}</p>
                                    @endif
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="px-5 pt-8 pb-20 sm:px-10">
        <div class="mx-auto flex max-w-[1600px] flex-col gap-4 md:flex-row">
            <div class="flex flex-1 flex-col justify-between gap-6 rounded-[2rem] bg-[#0f1f17] p-8 text-white sm:p-12">
                <h2 class="font-display text-5xl leading-[0.9] uppercase sm:text-7xl">Feel it <span class="text-[#d7f75b]">yourself.</span></h2>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('public.testDrive', ['vehicle' => $vehicle->slug]) }}" class="inline-flex items-center gap-2 rounded-full bg-[#d7f75b] px-6 py-3.5 text-sm font-bold tracking-wider text-[#0f1f17] uppercase transition-transform hover:-translate-y-0.5">
                        Book a test drive
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                    </a>
                    <a href="{{ config('site.contact.phone_href') }}" class="inline-flex items-center gap-2 rounded-full bg-white/10 px-6 py-3.5 text-sm font-bold tracking-wider uppercase transition-colors hover:bg-white/20">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-phone" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                        Call us
                    </a>
                </div>
            </div>
            @if ($next)
                <a href="{{ route('public.vehicles.show', $next) }}" class="group flex flex-col justify-between gap-6 rounded-[2rem] p-8 sm:p-12 md:w-[38%]" style="background: {{ $next->panel }}; color: {{ $next->panel_text }}">
                    <p class="text-xs font-bold tracking-[0.25em] uppercase opacity-60">Next vehicle</p>
                    <div class="flex items-end justify-between gap-4">
                        <p class="font-display text-5xl leading-[0.9] uppercase">{{ $next->name }}</p>
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right size-8 transition-transform group-hover:translate-x-2" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                    </div>
                </a>
            @endif
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        document.querySelectorAll("[data-story-toggle]").forEach(function (button) {
            button.addEventListener("click", function () {
                var body = button.parentElement.querySelector("[data-story-body]");
                if (!body) return;
                var expanded = body.classList.toggle("line-clamp-3") === false;
                button.textContent = expanded ? "Show less" : "Read their story";
            });
        });
    </script>
@endpush
