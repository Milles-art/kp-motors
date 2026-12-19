@extends('layouts.public')

@section('title', 'Kaypee Motors | Electric vehicles built for East Africa')
@section('description', config('site.tagline'))

@section('content')
    {{-- Hero: scroll-driven takeover --}}
    <section id="home-hero" class="relative h-[320vh] bg-white text-[#0f1f17] md:h-[400vh]" aria-label="Kaypee Motors" data-hero-section>
        <div class="sticky top-0 h-svh overflow-hidden bg-white">
            <div class="pointer-events-none absolute inset-0 mx-auto grid max-w-[1600px] grid-cols-4 px-5 sm:px-10">
                <div class="border-l border-black/[0.07]"></div>
                <div class="border-l border-black/[0.07]"></div>
                <div class="border-l border-black/[0.07]"></div>
                <div class="border-l border-r border-black/[0.07]"></div>
            </div>
            <div class="pointer-events-none absolute inset-x-0 top-[38%] border-t border-black/[0.07]"></div>
            <div class="pointer-events-none absolute inset-x-0 top-[66%] border-t border-black/[0.07]"></div>

            <div class="absolute top-1/2 left-1/2 size-[260vmax] rounded-full bg-[#d7f75b]" style="transform: translate(-50%, -50%) scale(0)" data-hero-circle></div>

            <div class="absolute inset-0 grid place-items-center opacity-0" data-hero-outline>
                <span class="font-display text-[28vw] leading-none whitespace-nowrap uppercase text-transparent lg:text-[22vw]" style="-webkit-text-stroke: 2px rgba(15,31,23,0.35)">Charge it</span>
            </div>

            <img src="/images/site/hero-car.jpg" alt="Kaypee electric vehicle" class="pointer-events-none absolute top-[52%] left-1/2 z-20 w-[min(92vw,1100px)] mix-blend-multiply" style="transform: translate(-50%, -50%)" data-hero-car/>

            <div class="absolute inset-0 z-30 flex flex-col pt-[88px]" data-hero-headline>
                <div class="mx-auto flex w-full max-w-[1600px] items-center justify-between px-5 pt-6 text-[11px] font-bold tracking-[0.25em] uppercase opacity-60 sm:px-10">
                    <p class="flex items-center gap-2"><span class="size-2 rounded-full bg-[#2fa866]"></span>Electric mobility / Since 2019</p>
                    <p class="hidden md:block">Dar es Salaam, TZ</p>
                </div>
                <div class="mx-auto flex w-full max-w-[1600px] flex-1 items-center px-4 sm:px-8">
                    <h1 class="sr-only">Drive electric. Built here.</h1>
                    <div aria-hidden="true" class="flex w-full flex-col gap-[34vh] font-display leading-[0.82] uppercase sm:gap-[6vh]">
                        <p class="flex justify-between gap-2 sm:items-end">
                            <span class="text-[clamp(3.2rem,14vw,5.5rem)] sm:text-[clamp(5rem,11.5vw,14rem)]">Drive</span>
                            <span class="text-[clamp(3.2rem,14vw,5.5rem)] text-[#2fa866] sm:text-[clamp(5rem,11.5vw,14rem)]">electric.</span>
                        </p>
                        <p class="flex justify-between gap-2 sm:items-end">
                            <span class="text-[clamp(3.2rem,14vw,5.5rem)] sm:text-[clamp(5rem,11.5vw,14rem)]">Built</span>
                            <span class="text-[clamp(3.2rem,14vw,5.5rem)] text-[#2fa866] sm:text-[clamp(5rem,11.5vw,14rem)]">here.</span>
                        </p>
                    </div>
                </div>
                <div class="relative z-40 mx-auto flex w-full max-w-[1600px] flex-col gap-5 px-5 pb-8 sm:flex-row sm:items-end sm:justify-between sm:px-10">
                    <div>
                        <p class="max-w-sm text-sm leading-6 opacity-70 sm:text-base">Sustainable electric vehicles designed, developed and built for East Africa.</p>
                        <div class="mt-5 flex flex-wrap gap-3">
                            <a href="#lineup" class="inline-flex items-center gap-2 rounded-full bg-[#d7f75b] px-6 py-3.5 text-sm font-bold tracking-wider text-[#0f1f17] uppercase shadow-[0_14px_30px_-10px_rgba(47,168,102,0.7)] transition-all hover:gap-3">
                                See the lineup
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                            </a>
                            <a href="#story" class="inline-flex items-center rounded-full bg-[#0f1f17] px-6 py-3.5 text-sm font-bold tracking-wider text-white uppercase transition-transform hover:-translate-y-0.5">Our story</a>
                        </div>
                    </div>
                    <p class="hidden items-center gap-2 text-xs font-bold tracking-[0.2em] uppercase opacity-60 sm:inline-flex">
                        Scroll to start the engine
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-down motion-safe:animate-bounce" aria-hidden="true"><path d="M12 5v14"/><path d="m19 12-7 7-7-7"/></svg>
                    </p>
                </div>
            </div>

            <div class="pointer-events-none absolute inset-0 z-30 opacity-0" data-hero-phase2>
                <p class="absolute top-28 left-5 font-display text-[18vw] leading-[0.85] uppercase sm:left-10 sm:text-[12vw] lg:text-[9vw]">Own<br>the <span class="text-[#2fa866]">road.</span></p>
                <a href="#lineup" class="pointer-events-auto absolute right-5 bottom-10 rounded-3xl bg-white/70 p-5 ring-1 ring-black/10 backdrop-blur-md transition-transform hover:-translate-y-1 sm:right-10 sm:p-6 lg:top-1/2 lg:bottom-auto lg:-translate-y-1/2">
                    <p class="text-xs font-bold tracking-[0.25em] uppercase opacity-70">Quality and safety first</p>
                    <p class="mt-2 font-display text-5xl uppercase">4 models</p>
                    <p class="mt-1 text-sm opacity-70">A72 / A72E / Van / Utility</p>
                    <ul class="mt-4 space-y-1.5 text-sm font-semibold">
                        @foreach (['Rigorous testing', 'Made for local roads', 'Built in Tanzania'] as $item)
                            <li class="flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-check" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
                                {{ $item }}
                            </li>
                        @endforeach
                    </ul>
                </a>
            </div>

            <div class="pointer-events-none absolute inset-0 z-30 opacity-0" data-hero-phase3>
                <div class="absolute top-32 left-5 sm:left-10">
                    <p class="font-display text-[16vw] leading-[0.9] uppercase sm:text-[11vw] lg:text-[7.5vw]">Go <span class="text-[#2fa866]">electric.</span></p>
                    <p class="mt-4 hidden max-w-xs text-sm opacity-70 lg:block">A cleaner, greener future for East African transport, starting in Dar es Salaam.</p>
                </div>
                <div class="pointer-events-auto absolute right-5 bottom-10 left-5 flex flex-wrap gap-3 sm:right-10 sm:left-auto">
                    <a href="{{ route('public.testDrive') }}" class="rounded-full bg-[#0f1f17] px-6 py-3.5 text-sm font-bold tracking-wider text-white uppercase">Book a test drive</a>
                    <a href="#lineup" class="rounded-full bg-[#d7f75b] px-6 py-3.5 text-sm font-bold tracking-wider text-[#0f1f17] uppercase">Explore models</a>
                </div>
            </div>

            <div class="absolute top-1/2 right-3 z-40 hidden -translate-y-1/2 flex-col items-center gap-3 sm:flex">
                <span class="text-[10px] font-bold tracking-[0.3em] uppercase opacity-60 [writing-mode:vertical-rl]" data-hero-rail-label>Meet it</span>
                <div class="h-24 w-px bg-black/15">
                    <div class="h-full w-full origin-top bg-[#0f1f17]" style="transform: scaleY(0)" data-hero-rail></div>
                </div>
            </div>

            <div class="absolute bottom-4 left-1/2 z-40 hidden -translate-x-1/2 gap-2 lg:flex" data-hero-pills>
                <span class="hero-pill is-active"></span>
                <span class="hero-pill"></span>
                <span class="hero-pill"></span>
                <span class="hero-pill"></span>
            </div>
        </div>
    </section>

    {{-- Marquee ribbons --}}
    <section aria-label="Highlights" class="relative z-10 -my-6 overflow-hidden py-10">
        <div class="-rotate-2 scale-105 overflow-hidden bg-[#0f1f17] py-4 text-white">
            <div class="kp-marquee flex w-max items-center">
                @for ($copy = 0; $copy < 2; $copy++)
                    @foreach (['Electric mobility', 'KP A72', 'KP A72E', 'Kaypee Van', 'Sustainable transport', 'Made in East Africa'] as $word)
                        <span class="flex items-center gap-6 px-6 font-display text-3xl whitespace-nowrap uppercase sm:text-5xl" @if ($copy) aria-hidden="true" @endif>{{ $word }} <span class="size-3 rotate-45 bg-[#d7f75b]"></span></span>
                    @endforeach
                @endfor
            </div>
        </div>
        <div class="-mt-3 rotate-1 scale-105 overflow-hidden bg-[#d7f75b] py-4 text-[#0f1f17]">
            <div class="kp-marquee-reverse flex w-max items-center">
                @for ($copy = 0; $copy < 2; $copy++)
                    @foreach (['Electric mobility', 'KP A72', 'KP A72E', 'Kaypee Van', 'Sustainable transport', 'Made in East Africa'] as $word)
                        <span class="flex items-center gap-6 px-6 font-display text-3xl whitespace-nowrap uppercase sm:text-5xl" @if ($copy) aria-hidden="true" @endif>{{ $word }} <span class="size-3 rotate-45 bg-[#0f1f17]"></span></span>
                    @endforeach
                @endfor
            </div>
        </div>
    </section>

    {{-- Lineup: pinned horizontal scroller --}}
    <section id="lineup" class="relative md:h-[400vh]" data-lineup-section>
        <div class="flex flex-col overflow-hidden md:sticky md:top-0 md:h-screen">
            <header class="mx-auto flex w-full max-w-[1600px] items-end justify-between px-5 pt-24 pb-6 sm:px-10">
                <div>
                    <p class="text-xs font-bold tracking-[0.25em] text-muted-foreground uppercase">Section 02 / The lineup</p>
                    <h2 class="mt-2 font-display text-5xl leading-none uppercase sm:text-7xl">Pick your drive</h2>
                </div>
                <div class="hidden w-48 sm:block">
                    <div class="h-1 overflow-hidden rounded-full bg-border">
                        <div class="h-full origin-left bg-foreground" style="transform: scaleX(0)" data-lineup-progress></div>
                    </div>
                </div>
            </header>
            <div class="no-scrollbar flex min-h-0 flex-1 snap-x snap-mandatory overflow-x-auto pb-8 md:w-[400%] md:snap-none md:overflow-visible" data-lineup-track>
                @foreach ($vehicles as $vehicle)
                    <div class="h-full w-[85vw] shrink-0 snap-center px-3 sm:px-5 md:w-1/4">
                        <article class="relative grid h-full min-h-[70vh] overflow-hidden rounded-[2rem] md:min-h-0 md:grid-cols-[1fr_1.3fr]" style="background: {{ $vehicle->panel }}; color: {{ $vehicle->panel_text }}">
                            <div class="relative z-10 flex flex-col justify-between p-7 sm:p-12">
                                <span class="font-display text-2xl opacity-50">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                <div>
                                    <p class="mt-3 text-xs font-bold tracking-[0.25em] uppercase opacity-60">{{ $vehicle->kicker }}</p>
                                    <h3 class="mt-2 font-display text-[clamp(3rem,7vw,7.5rem)] leading-[0.85] uppercase">{{ $vehicle->name }}</h3>
                                    <p class="mt-4 max-w-xs text-base opacity-80">{{ $vehicle->description }}</p>
                                    <ul class="mt-5 hidden space-y-2 text-sm sm:block">
                                        @foreach ($vehicle->points ?? [] as $point)
                                            <li class="flex items-center gap-2">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-check" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
                                                {{ $point }}
                                            </li>
                                        @endforeach
                                    </ul>
                                    <div class="mt-6 flex flex-wrap gap-2">
                                        <a href="{{ route('public.vehicles.show', $vehicle) }}" class="inline-flex items-center gap-1.5 rounded-full bg-[#0f1f17] px-6 py-3.5 text-sm font-bold tracking-wider text-white uppercase shadow-lg transition-transform hover:-translate-y-0.5">
                                            Explore
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-up-right" aria-hidden="true"><path d="M7 7h10v10"/><path d="M7 17 17 7"/></svg>
                                        </a>
                                        <a href="{{ route('public.testDrive', ['vehicle' => $vehicle->slug]) }}" class="rounded-full bg-white/70 px-6 py-3.5 text-sm font-bold tracking-wider uppercase ring-1 ring-black/10 transition-transform hover:-translate-y-0.5">Test drive</a>
                                    </div>
                                </div>
                            </div>
                            <div class="pointer-events-none absolute inset-0 flex items-end justify-center overflow-hidden p-4 md:relative md:items-center md:p-8">
                                <img src="{{ $vehicle->image }}" alt="{{ $vehicle->name }}" class="max-h-full w-full object-contain opacity-40 mix-blend-multiply md:opacity-100"/>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Story --}}
    <section id="story" class="px-5 py-28 sm:px-10">
        <div class="mx-auto max-w-[1600px]">
            <p class="text-xs font-bold tracking-[0.25em] text-muted-foreground uppercase">Section 03 / Our story</p>
            <h2 class="kp-reveal mt-6 max-w-6xl font-display text-[clamp(2.4rem,6vw,6rem)] leading-[0.95] uppercase">We design, develop and build electric vehicles for a cleaner, greener East Africa.</h2>
            <div class="mt-16 aspect-[16/9] overflow-hidden rounded-[2rem]">
                <img src="/images/site/road.jpg" alt="Kaypee electric vehicle on a Dar es Salaam coastal road" class="size-full object-cover"/>
            </div>
            <dl class="mt-14 grid gap-8 sm:grid-cols-3">
                @foreach ([['2019', 'Founded in Dar es Salaam'], ['04', 'Electric models on the road'], ['0', 'Tailpipe emissions']] as [$value, $label])
                    <div class="border-t border-border pt-6">
                        <dd class="font-display text-7xl leading-none sm:text-8xl">{{ $value }}</dd>
                        <dt class="mt-3 text-muted-foreground">{{ $label }}</dt>
                    </div>
                @endforeach
            </dl>
        </div>
    </section>

    {{-- Driver stories --}}
    @if ($stories->isNotEmpty())
        <section class="px-5 pt-0 pb-24 sm:px-10" aria-label="Driver stories">
            <div class="mx-auto max-w-[1600px] rounded-[2rem] bg-[#0f1f17] px-6 py-14 text-white sm:px-12 sm:py-20">
                <p class="text-xs font-bold tracking-[0.25em] text-white/60 uppercase">Driver stories</p>
                <h2 class="mt-3 font-display text-5xl leading-[0.9] text-balance uppercase sm:text-7xl">Heard from the <span class="text-[#d7f75b]">road</span></h2>
                <div class="mt-12 grid gap-4 md:grid-cols-2 {{ $stories->count() > 2 ? 'xl:grid-cols-3' : '' }}">
                    @foreach ($stories as $story)
                        <article class="flex min-w-0 flex-col overflow-hidden rounded-3xl bg-white/[0.06] ring-1 ring-white/10">
                            @if ($story->photo_path)
                                <img src="{{ Storage::url($story->photo_path) }}" alt="" class="aspect-[4/3] w-full object-cover"/>
                            @endif
                            <div class="flex flex-1 flex-col p-6 sm:p-8">
                                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="currentColor" class="size-8 text-[#d7f75b]" aria-hidden="true"><path d="M10 7H6a4 4 0 0 0-4 4v6h8v-6H6a2 2 0 0 1 2-2h2Zm12 0h-4a4 4 0 0 0-4 4v6h8v-6h-4a2 2 0 0 1 2-2h2Z"/></svg>
                                <blockquote class="mt-4 text-xl leading-snug font-medium sm:text-2xl">{{ $story->quote }}</blockquote>
                                @if ($story->body)
                                    <p class="mt-2 line-clamp-3 text-white/70" data-story-body>{{ $story->body }}</p>
                                    <button type="button" class="mt-2 w-fit text-sm font-bold tracking-wider text-[#d7f75b] uppercase hover:underline" data-story-toggle>Read their story</button>
                                @endif
                                <div class="mt-auto flex items-center gap-3 pt-8">
                                    @unless ($story->photo_path)
                                        <span class="grid size-11 place-items-center rounded-full bg-[#d7f75b] font-display text-lg text-[#0f1f17]">{{ collect(explode(' ', $story->name))->take(2)->map(fn ($part) => mb_substr($part, 0, 1))->implode('') }}</span>
                                    @endunless
                                    <div class="min-w-0">
                                        <p class="truncate font-display text-xl tracking-wide uppercase">{{ $story->name }}</p>
                                        @if ($story->role_or_company)
                                            <p class="truncate text-sm text-white/60">{{ $story->role_or_company }}</p>
                                        @endif
                                    </div>
                                    @if ($story->vehicle)
                                        <a class="ml-auto shrink-0 rounded-full bg-white/10 px-3 py-1.5 text-xs font-bold tracking-wider uppercase hover:bg-white/20" href="{{ route('public.vehicles.show', $story->vehicle) }}">{{ $story->vehicle->name }}</a>
                                    @endif
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Projects --}}
    <section id="projects" class="bg-[#0f1f17] px-5 py-28 text-white sm:px-10">
        <div class="mx-auto max-w-[1600px]">
            <div class="flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-xs font-bold tracking-[0.25em] uppercase opacity-60">Section 04 / Delivered</p>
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
                                <p class="truncate font-display text-3xl uppercase sm:text-4xl">{{ $vehicle->name }}</p>
                            </div>
                            <span class="grid size-11 shrink-0 place-items-center rounded-full bg-[#0f1f17] text-white transition-transform group-hover:rotate-45">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-up-right" aria-hidden="true"><path d="M7 7h10v10"/><path d="M7 17 17 7"/></svg>
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Contact --}}
    @php $contact = config('site.contact'); @endphp
    <section id="contact" class="px-5 py-28 sm:px-10">
        <div class="mx-auto grid max-w-[1600px] gap-12 lg:grid-cols-2">
            <div>
                <p class="text-xs font-bold tracking-[0.25em] text-muted-foreground uppercase">Section 05 / Contact</p>
                <h2 class="mt-2 font-display text-6xl leading-[0.9] uppercase sm:text-8xl">Ready to go<br>electric?</h2>
                <a href="{{ route('public.testDrive') }}" class="mt-8 inline-flex items-center gap-2 rounded-full bg-accent px-7 py-4 text-sm font-bold tracking-wider text-accent-foreground uppercase transition-all hover:gap-3">
                    Book a test drive
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-up-right" aria-hidden="true"><path d="M7 7h10v10"/><path d="M7 17 17 7"/></svg>
                </a>
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <a href="{{ $contact['phone_href'] }}" class="rounded-3xl bg-card p-6 ring-1 ring-border transition-transform hover:-translate-y-1">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-phone size-6" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                    <p class="mt-6 text-xs font-bold tracking-[0.2em] text-muted-foreground uppercase">Call us</p>
                    <p class="mt-1 text-lg font-semibold break-words">{{ $contact['phone'] }}</p>
                </a>
                <a href="mailto:{{ $contact['email'] }}" class="rounded-3xl bg-card p-6 ring-1 ring-border transition-transform hover:-translate-y-1">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-mail size-6" aria-hidden="true"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                    <p class="mt-6 text-xs font-bold tracking-[0.2em] text-muted-foreground uppercase">Email</p>
                    <p class="mt-1 text-lg font-semibold break-words">{{ $contact['email'] }}</p>
                </a>
                <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($contact['address']) }}" target="_blank" rel="noreferrer" class="rounded-3xl bg-card p-6 ring-1 ring-border transition-transform hover:-translate-y-1">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-map-pin size-6" aria-hidden="true"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/></svg>
                    <p class="mt-6 text-xs font-bold tracking-[0.2em] text-muted-foreground uppercase">Visit</p>
                    <p class="mt-1 text-lg font-semibold break-words">{{ $contact['address'] }}</p>
                </a>
                <div class="rounded-3xl bg-card p-6 ring-1 ring-border">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-clock size-6" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                    <p class="mt-6 text-xs font-bold tracking-[0.2em] text-muted-foreground uppercase">Hours</p>
                    <p class="mt-1 text-lg font-semibold break-words">{{ $contact['hours'] }}</p>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        (function () {
            var clamp01 = function (v) { return Math.min(1, Math.max(0, v)); };
            var map = function (v, a, b) { return clamp01((v - a) / (b - a)); };
            var lerp = function (a, b, t) { return a + (b - a) * t; };
            var fade = function (p, inA, inB, outA, outB) { return Math.min(map(p, inA, inB), 1 - map(p, outA, outB)); };
            var piecewise = function (p, xs, ys) {
                for (var i = 1; i < xs.length; i++) {
                    if (p <= xs[i]) return lerp(ys[i - 1], ys[i], map(p, xs[i - 1], xs[i]));
                }
                return ys[ys.length - 1];
            };

            // Scroll hero
            var section = document.querySelector("[data-hero-section]");
            if (section) {
                var circle = section.querySelector("[data-hero-circle]");
                var outline = section.querySelector("[data-hero-outline]");
                var car = section.querySelector("[data-hero-car]");
                var headline = section.querySelector("[data-hero-headline]");
                var phase2 = section.querySelector("[data-hero-phase2]");
                var phase3 = section.querySelector("[data-hero-phase3]");
                var rail = section.querySelector("[data-hero-rail]");
                var railLabel = section.querySelector("[data-hero-rail-label]");
                var pills = section.querySelectorAll(".hero-pill");
                var labels = ["Meet it", "Charge it", "Own it", "Drive it"];
                var ticking = false;

                var update = function () {
                    ticking = false;
                    var total = section.offsetHeight - window.innerHeight;
                    if (total <= 0) return;
                    var p = clamp01(-section.getBoundingClientRect().top / total);

                    headline.style.opacity = 1 - map(p, 0.16, 0.22);
                    headline.style.transform = "translateY(" + (-120 * map(p, 0, 0.22)) + "px)";
                    circle.style.transform = "translate(-50%, -50%) scale(" + map(p, 0.14, 0.34) + ")";
                    outline.style.opacity = fade(p, 0.22, 0.3, 0.46, 0.52);
                    outline.style.transform = "scale(" + lerp(0.85, 1.1, map(p, 0.22, 0.52)) + ")";

                    var scale = piecewise(p, [0, 0.3, 0.55, 0.8, 1], [0.92, 1.15, 0.9, 0.82, 0.82]);
                    var x = piecewise(p, [0, 0.3, 0.55, 0.8], [0, 0, -18, 16]);
                    var rotate = piecewise(p, [0, 0.3, 0.55, 0.8], [-3, 0, 2, -1]);
                    car.style.transform = "translate(-50%, -50%) translateX(" + x + "%) scale(" + scale + ") rotate(" + rotate + "deg)";

                    phase2.style.opacity = fade(p, 0.52, 0.58, 0.74, 0.78);
                    phase2.style.transform = "translateY(" + 60 * (1 - map(p, 0.52, 0.58)) + "px)";
                    phase3.style.opacity = map(p, 0.8, 0.86);
                    phase3.style.transform = "translateY(" + 60 * (1 - map(p, 0.8, 0.86)) + "px)";
                    rail.style.transform = "scaleY(" + p + ")";

                    var phase = p < 0.22 ? 0 : p < 0.5 ? 1 : p < 0.78 ? 2 : 3;
                    railLabel.textContent = labels[phase];
                    pills.forEach(function (pill, i) { pill.classList.toggle("is-active", i === phase); });
                };

                window.addEventListener("scroll", function () {
                    if (!ticking) { ticking = true; requestAnimationFrame(update); }
                }, { passive: true });
                window.addEventListener("resize", update);
                update();
            }

            // Pinned lineup scroller (desktop only)
            var lineup = document.querySelector("[data-lineup-section]");
            if (lineup && window.matchMedia("(min-width: 768px)").matches) {
                var track = lineup.querySelector("[data-lineup-track]");
                var progress = lineup.querySelector("[data-lineup-progress]");
                var tickingL = false;
                var updateLineup = function () {
                    tickingL = false;
                    var total = lineup.offsetHeight - window.innerHeight;
                    if (total <= 0) return;
                    var p = clamp01(-lineup.getBoundingClientRect().top / total);
                    track.style.transform = "translateX(" + (-75 * p) + "%)";
                    progress.style.transform = "scaleX(" + p + ")";
                };
                window.addEventListener("scroll", function () {
                    if (!tickingL) { tickingL = true; requestAnimationFrame(updateLineup); }
                }, { passive: true });
                updateLineup();
            }

            // Story body toggles
            document.querySelectorAll("[data-story-toggle]").forEach(function (button) {
                button.addEventListener("click", function () {
                    var body = button.parentElement.querySelector("[data-story-body]");
                    if (!body) return;
                    var expanded = body.classList.toggle("line-clamp-3") === false;
                    button.textContent = expanded ? "Show less" : "Read their story";
                });
            });
        })();
    </script>
@endpush
