@extends('layouts.public')

@section('title', 'Book a test drive | Kaypee Motors')
@section('description', 'Book a free test drive of a Kaypee Motors electric vehicle at our Msasani showroom in Dar es Salaam.')

@section('content')
    @php
        $contact = config('site.contact');
        $slots = config('site.test_drive.time_slots');
        $timelines = config('site.test_drive.timelines');
        $fleets = config('site.test_drive.fleet_sizes');
        $selectedSlug = old('vehicle', $initialVehicle?->slug);

        $startStep = 1;
        if ($errors->any()) {
            if ($errors->hasAny(['full_name', 'phone', 'email', 'notes'])) {
                $startStep = 4;
            } elseif ($errors->hasAny(['preferred_date', 'time_slot'])) {
                $startStep = 3;
            } elseif ($errors->hasAny(['use_type', 'timeline', 'company_name', 'fleet_size', 'business_use'])) {
                $startStep = 2;
            }
        } elseif ($initialVehicle) {
            $startStep = 2;
        }
        $stepTitles = [1 => 'Choose your vehicle', 2 => 'How will you use it?', 3 => 'Pick a day and time', 4 => 'Your details'];
    @endphp

    @component('public.partials.page-hero', [
        'kicker' => 'Free test drive',
        'title' => $initialVehicle ? 'Drive the '.$initialVehicle->name : 'Feel the electric drive',
    ])
        <div class="flex flex-wrap gap-x-6 gap-y-2 text-sm text-muted-foreground">
            <span class="inline-flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-map-pin size-4" aria-hidden="true"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/></svg>
                Tirdo Complex, Msasani
            </span>
            <span class="inline-flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-clock size-4" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                Open {{ $contact['hours'] }}
            </span>
            <a class="inline-flex items-center gap-2 hover:text-foreground" href="{{ $contact['phone_href'] }}">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-phone size-4" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                {{ $contact['phone'] }}
            </a>
        </div>
    @endcomponent

    <section class="px-5 pb-24 sm:px-10">
        <div class="mx-auto max-w-[1600px]">
            @if ($booked)
                <div class="relative overflow-hidden rounded-[2rem] bg-[#d7f75b] p-6 text-[#0f1f17] sm:p-12">
                    <span class="inline-flex size-16 items-center justify-center rounded-full bg-[#0f1f17] text-[#d7f75b]">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-check size-8" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
                    </span>
                    <h2 class="mt-6 font-display text-[clamp(3rem,8vw,7rem)] leading-[0.85] uppercase">You are booked in, {{ str(explode(' ', $booked->full_name)[0] ?? '') }}.</h2>
                    <p class="mt-4 max-w-xl text-lg">We have your request. Our team will call you on <strong>{{ $booked->phone }}</strong> within one working day to confirm the time.</p>
                    <div class="mt-8 grid gap-6 md:grid-cols-[1fr_1.2fr] md:items-center">
                        <dl class="space-y-2 rounded-2xl bg-white/60 p-5">
                            @foreach ([
                                'Vehicle' => $booked->vehicle?->name ?? '-',
                                'Use' => ucfirst($booked->use_type).($booked->company_name ? ' / '.$booked->company_name : ''),
                                'Buying' => $timelines[$booked->timeline] ?? '-',
                                'When' => $booked->preferred_date->format('D j M').', '.strtok($slots[$booked->time_slot] ?? '-', ' ('),
                                'Name' => $booked->full_name,
                                'Phone' => $booked->phone,
                            ] as $label => $value)
                                <div class="flex justify-between gap-3 text-sm">
                                    <dt class="opacity-60">{{ $label }}</dt>
                                    <dd class="text-right font-semibold">{{ $value }}</dd>
                                </div>
                            @endforeach
                        </dl>
                        @if ($booked->vehicle)
                            <img src="{{ $booked->vehicle->image }}" alt="{{ $booked->vehicle->name }}" class="w-full object-contain mix-blend-multiply"/>
                        @endif
                    </div>
                    <div class="mt-8 flex flex-wrap gap-3">
                        @if ($booked->vehicle)
                            <a href="{{ route('public.vehicles.show', $booked->vehicle) }}" class="rounded-full bg-[#0f1f17] px-6 py-3.5 text-sm font-bold tracking-wider text-white uppercase">Read up on the {{ $booked->vehicle->name }}</a>
                        @endif
                        <a href="{{ $contact['phone_href'] }}" class="inline-flex items-center gap-2 rounded-full bg-white/60 px-6 py-3.5 text-sm font-bold tracking-wider uppercase hover:bg-white">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-phone size-4" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                            Need it sooner? Call us
                        </a>
                    </div>
                </div>
            @else
                <form method="POST" action="{{ route('public.testDrive.store') }}" data-booking-form data-start-step="{{ $startStep }}" novalidate>
                    @csrf
                    <input type="text" name="website" value="" class="hidden" tabindex="-1" autocomplete="off">

                    <div class="grid gap-6 lg:grid-cols-[1fr_380px] lg:items-start">
                        <div class="rounded-[2rem] bg-card p-5 ring-1 ring-border sm:p-8">
                            <ol class="flex gap-2 pb-6" aria-label="Booking progress">
                                @foreach ($stepTitles as $number => $title)
                                    <li class="flex-1">
                                        <button type="button" class="block w-full" data-step-goto="{{ $number }}" @if ($number > $startStep) disabled @endif aria-label="Step {{ $number }}: {{ $title }}">
                                            <span class="block h-1.5 rounded-full transition-colors {{ $number <= $startStep ? 'bg-foreground' : 'bg-border' }}" data-step-bar="{{ $number }}"></span>
                                        </button>
                                    </li>
                                @endforeach
                            </ol>

                            <p class="text-xs font-bold tracking-[0.25em] text-muted-foreground uppercase">Step <span data-step-counter>{{ $startStep }}</span> of 4</p>
                            <h2 class="pt-1 pb-6 font-display text-4xl leading-none uppercase sm:text-5xl" data-step-title>{{ $stepTitles[$startStep] }}</h2>

                            <div class="-m-1 overflow-hidden p-1">
                                {{-- Step 1: vehicle --}}
                                <section data-step="1" class="{{ $startStep === 1 ? '' : 'hidden' }}">
                                    <div class="grid gap-3 sm:grid-cols-2">
                                        @foreach ($vehicles as $vehicle)
                                            <label class="relative cursor-pointer overflow-hidden rounded-2xl ring-1 ring-border transition has-[:checked]:ring-2 has-[:checked]:ring-foreground">
                                                <input type="radio" name="vehicle" value="{{ $vehicle->slug }}" class="sr-only" data-name="{{ $vehicle->name }}" @checked($selectedSlug === $vehicle->slug)>
                                                <span class="flex aspect-[16/10] items-center justify-center p-3" style="background: {{ $vehicle->panel }}">
                                                    <img src="{{ $vehicle->image }}" alt="" loading="lazy" class="max-h-full w-full object-contain mix-blend-multiply">
                                                </span>
                                                <span class="flex items-center justify-between gap-3 p-4">
                                                    <span>
                                                        <span class="block truncate font-display text-2xl uppercase">{{ $vehicle->name }}</span>
                                                        <span class="block text-xs tracking-wider uppercase opacity-70">{{ ucfirst($vehicle->category) }} / {{ $vehicle->highlights[0]['value'] ?? '' }}</span>
                                                    </span>
                                                    <span class="hidden size-8 shrink-0 place-items-center rounded-full bg-accent text-accent-foreground has-[:checked]:grid">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-check size-4" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
                                                    </span>
                                                </span>
                                            </label>
                                        @endforeach
                                    </div>
                                    @error('vehicle') <p role="alert" class="pt-3 text-sm font-medium text-destructive">{{ $message }}</p> @enderror
                                </section>

                                {{-- Step 2: use --}}
                                <section data-step="2" class="{{ $startStep === 2 ? '' : 'hidden' }} space-y-8">
                                    <div>
                                        <h3 class="pb-3 text-sm font-bold tracking-wider uppercase">Who is it for?</h3>
                                        <div class="grid gap-3 sm:grid-cols-2">
                                            @foreach (['personal' => ['Personal', 'For me or my family'], 'business' => ['Business', 'For my company or fleet']] as $value => [$label, $hint])
                                                <label class="flex cursor-pointer items-center gap-4 rounded-2xl p-5 ring-1 ring-border transition has-[:checked]:bg-primary has-[:checked]:text-primary-foreground">
                                                    <input type="radio" name="use_type" value="{{ $value }}" class="sr-only" @checked(old('use_type', 'personal') === $value)>
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide size-7 shrink-0" aria-hidden="true"><circle cx="12" cy="8" r="5"/><path d="M20 21a8 8 0 0 0-16 0"/></svg>
                                                    <span>
                                                        <span class="block font-display text-3xl uppercase">{{ $label }}</span>
                                                        <span class="text-sm opacity-75">{{ $hint }}</span>
                                                    </span>
                                                </label>
                                            @endforeach
                                        </div>
                                        @error('use_type') <p role="alert" class="pt-3 text-sm font-medium text-destructive">{{ $message }}</p> @enderror
                                    </div>

                                    <div class="{{ old('use_type') === 'business' ? '' : 'hidden' }}" data-business-panel>
                                        <div class="space-y-5 rounded-2xl bg-secondary p-5">
                                            <div>
                                                <label class="text-sm font-semibold" for="company_name">Company name</label>
                                                <input id="company_name" name="company_name" type="text" value="{{ old('company_name') }}" placeholder="Bahari Logistics Ltd" maxlength="120" class="mt-1 h-12 w-full rounded-xl border border-input bg-background px-4 text-base">
                                                @error('company_name') <p class="mt-1 text-sm font-medium text-destructive">{{ $message }}</p> @enderror
                                            </div>
                                            <div>
                                                <p class="pb-2 text-sm font-medium">How many vehicles do you need?</p>
                                                <div class="grid grid-cols-2 gap-2 sm:grid-cols-4">
                                                    @foreach ($fleets as $value => $label)
                                                        <label class="cursor-pointer rounded-xl p-3 text-center text-sm font-semibold ring-1 ring-border transition has-[:checked]:bg-primary has-[:checked]:text-primary-foreground">
                                                            <input type="radio" name="fleet_size" value="{{ $value }}" class="sr-only" @checked(old('fleet_size') === $value)>
                                                            {{ $label }}
                                                        </label>
                                                    @endforeach
                                                </div>
                                                @error('fleet_size') <p class="mt-1 text-sm font-medium text-destructive">{{ $message }}</p> @enderror
                                            </div>
                                            <div>
                                                <label class="text-sm font-semibold" for="business_use">What will the vehicles do? (optional)</label>
                                                <textarea id="business_use" name="business_use" rows="2" maxlength="500" placeholder="Deliveries across Kinondoni, about 80 km a day" class="mt-1 w-full rounded-xl border border-input bg-background px-4 py-3 text-base">{{ old('business_use') }}</textarea>
                                            </div>
                                        </div>
                                    </div>

                                    <div>
                                        <h3 class="pb-3 text-sm font-bold tracking-wider uppercase">When are you planning to buy?</h3>
                                        <div class="grid grid-cols-2 gap-2 sm:grid-cols-4">
                                            @foreach ($timelines as $value => $label)
                                                <label class="cursor-pointer rounded-xl p-3 text-center text-sm font-semibold ring-1 ring-border transition has-[:checked]:bg-primary has-[:checked]:text-primary-foreground">
                                                    <input type="radio" name="timeline" value="{{ $value }}" class="sr-only" data-label="{{ $label }}" @checked(old('timeline') === $value)>
                                                    {{ $label }}
                                                </label>
                                            @endforeach
                                        </div>
                                        @error('timeline') <p role="alert" class="pt-3 text-sm font-medium text-destructive">{{ $message }}</p> @enderror
                                    </div>
                                </section>

                                {{-- Step 3: schedule --}}
                                <section data-step="3" class="{{ $startStep === 3 ? '' : 'hidden' }} space-y-8">
                                    <div>
                                        <h3 class="pb-3 text-sm font-bold tracking-wider uppercase">Pick a day</h3>
                                        <div class="-mx-1 flex snap-x gap-2 overflow-x-auto px-1 pt-1 pb-2">
                                            @for ($i = 0; $i < 21; $i++)
                                                @php $day = now()->addDays($i); @endphp
                                                <label class="w-20 shrink-0 cursor-pointer snap-start rounded-xl p-3 text-center ring-1 ring-border transition has-[:checked]:bg-primary has-[:checked]:text-primary-foreground">
                                                    <input type="radio" name="preferred_date" value="{{ $day->format('Y-m-d') }}" class="sr-only" data-label="{{ $day->format('D j M') }}" aria-label="{{ $day->format('l j F') }}" @checked(old('preferred_date') === $day->format('Y-m-d'))>
                                                    <span class="block text-[11px] font-bold tracking-widest uppercase opacity-70">{{ $day->format('D') }}</span>
                                                    <span class="block font-display text-3xl">{{ $day->format('j') }}</span>
                                                    <span class="block text-xs opacity-70">{{ $day->format('M') }}</span>
                                                    @if ($day->isSunday())
                                                        <span class="mt-1 block text-[10px] uppercase opacity-60">Limited</span>
                                                    @endif
                                                </label>
                                            @endfor
                                        </div>
                                        @error('preferred_date') <p role="alert" class="pt-3 text-sm font-medium text-destructive">{{ $message }}</p> @enderror
                                    </div>
                                    <div>
                                        <h3 class="pb-3 text-sm font-bold tracking-wider uppercase">Preferred time</h3>
                                        <div class="grid gap-2 sm:grid-cols-3">
                                            @foreach ($slots as $value => $label)
                                                <label class="flex cursor-pointer items-center gap-3 rounded-xl p-4 text-sm font-semibold ring-1 ring-border transition has-[:checked]:bg-primary has-[:checked]:text-primary-foreground">
                                                    <input type="radio" name="time_slot" value="{{ $value }}" class="sr-only" data-label="{{ strtok($label, ' (') }}" @checked(old('time_slot') === $value)>
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-clock size-5 shrink-0" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                                                    {{ $label }}
                                                </label>
                                            @endforeach
                                        </div>
                                        @error('time_slot') <p role="alert" class="pt-3 text-sm font-medium text-destructive">{{ $message }}</p> @enderror
                                        <p class="pt-3 text-sm text-muted-foreground">Drives start from our showroom at Tirdo Complex, Msasani. We will confirm the exact time by phone.</p>
                                    </div>
                                </section>

                                {{-- Step 4: contact --}}
                                <section data-step="4" class="{{ $startStep === 4 ? '' : 'hidden' }} space-y-5">
                                    <div class="grid gap-5 sm:grid-cols-2">
                                        <label class="text-sm font-semibold sm:col-span-2">Full name
                                            <input name="full_name" type="text" value="{{ old('full_name') }}" placeholder="Amina Juma" autocomplete="name" maxlength="100" class="mt-1 h-12 w-full rounded-xl border border-input bg-background px-4 text-base">
                                            @error('full_name') <span class="mt-1 block text-sm font-medium text-destructive">{{ $message }}</span> @enderror
                                        </label>
                                        <label class="text-sm font-semibold">Phone number
                                            <input name="phone" type="tel" value="{{ old('phone') }}" placeholder="+255 712 345 678" autocomplete="tel" class="mt-1 h-12 w-full rounded-xl border border-input bg-background px-4 text-base">
                                            @error('phone') <span class="mt-1 block text-sm font-medium text-destructive">{{ $message }}</span> @enderror
                                        </label>
                                        <label class="text-sm font-semibold">Email (optional)
                                            <input name="email" type="email" value="{{ old('email') }}" placeholder="amina@example.com" autocomplete="email" maxlength="200" class="mt-1 h-12 w-full rounded-xl border border-input bg-background px-4 text-base">
                                            @error('email') <span class="mt-1 block text-sm font-medium text-destructive">{{ $message }}</span> @enderror
                                        </label>
                                        <label class="text-sm font-semibold sm:col-span-2">Anything we should know? (optional)
                                            <textarea name="notes" rows="3" maxlength="1000" placeholder="I would like to try the fast charger too" class="mt-1 w-full rounded-xl border border-input bg-background px-4 py-3 text-base">{{ old('notes') }}</textarea>
                                            @error('notes') <span class="mt-1 block text-sm font-medium text-destructive">{{ $message }}</span> @enderror
                                        </label>
                                    </div>
                                    <p class="text-xs text-muted-foreground">We only use your details to arrange your test drive and follow up about Kaypee vehicles.</p>
                                </section>
                            </div>

                            <div class="mt-8 flex items-center justify-between gap-3 border-t border-border pt-6">
                                <button type="button" class="inline-flex items-center gap-2 rounded-full px-4 py-3 text-sm font-bold tracking-wider uppercase hover:bg-secondary {{ $startStep > 1 ? '' : 'invisible' }}" data-step-back>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-left" aria-hidden="true"><path d="m12 19-7-7 7-7"/><path d="M19 12H5"/></svg>
                                    Back
                                </button>
                                <button type="button" class="inline-flex items-center gap-2 rounded-full bg-accent px-7 py-3.5 text-sm font-bold tracking-wider text-accent-foreground uppercase transition-transform hover:-translate-y-0.5" data-step-next>
                                    <span data-step-next-label>Continue</span>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                                </button>
                            </div>
                        </div>

                        <aside class="overflow-hidden rounded-[2rem] bg-[#0f1f17] text-white lg:sticky lg:top-24">
                            <div class="flex aspect-[16/9] items-center justify-center p-5 transition-colors duration-500" data-summary-panel style="background: #1c3327">
                                <img src="" alt="" class="hidden max-h-full w-full object-contain mix-blend-multiply" data-summary-image>
                                <p class="font-display text-3xl text-white/40 uppercase" data-summary-placeholder>Your Kaypee</p>
                            </div>
                            <div class="p-6">
                                <p class="text-xs font-bold tracking-[0.25em] text-[#d7f75b] uppercase">Your test drive</p>
                                <dl class="mt-4 space-y-3">
                                    @foreach (['Vehicle' => 'vehicle', 'Use' => 'use', 'Buying' => 'buying', 'When' => 'when', 'Name' => 'name', 'Phone' => 'phone'] as $label => $key)
                                        <div class="flex items-start justify-between gap-3 text-sm">
                                            <dt class="shrink-0 text-white/55">{{ $label }}</dt>
                                            <dd class="min-w-0 text-right font-semibold"><span class="block truncate" data-summary="{{ $key }}">-</span></dd>
                                        </div>
                                    @endforeach
                                </dl>
                                <p class="mt-6 border-t border-white/15 pt-4 text-xs text-white/55">Free, no obligation. About 30 minutes with a Kaypee product specialist.</p>
                            </div>
                        </aside>
                    </div>
                </form>

                <script>
                    (function () {
                        var form = document.querySelector("[data-booking-form]");
                        if (!form) return;

                        var steps = Array.from(form.querySelectorAll("[data-step]"));
                        var bars = Array.from(form.querySelectorAll("[data-step-bar]"));
                        var gotos = Array.from(form.querySelectorAll("[data-step-goto]"));
                        var titles = @json($stepTitles);
                        var counter = form.querySelector("[data-step-counter]");
                        var titleEl = form.querySelector("[data-step-title]");
                        var back = form.querySelector("[data-step-back]");
                        var next = form.querySelector("[data-step-next]");
                        var nextLabel = form.querySelector("[data-step-next-label]");
                        var businessPanel = form.querySelector("[data-business-panel]");
                        var current = Number(form.dataset.startStep) || 1;

                        function show(step) {
                            current = Math.min(4, Math.max(1, step));
                            steps.forEach(function (panel, i) {
                                panel.classList.toggle("hidden", i + 1 !== current);
                            });
                            bars.forEach(function (bar, i) {
                                bar.classList.toggle("bg-foreground", i + 1 <= current);
                                bar.classList.toggle("bg-border", i + 1 > current);
                            });
                            gotos.forEach(function (button, i) { button.disabled = i + 1 > current; });
                            counter.textContent = current;
                            titleEl.textContent = titles[current];
                            back.classList.toggle("invisible", current === 1);
                            nextLabel.textContent = current === 4 ? "Request test drive" : "Continue";
                        }

                        function valid(step) {
                            var panel = steps[step - 1];
                            var ok = true;
                            panel.querySelectorAll("input, select, textarea").forEach(function (field) {
                                if (field.closest(".hidden") || field.type === "hidden") return;
                                if (field.type === "radio") {
                                    if (!ok || field.checked) return;
                                    var group = panel.querySelectorAll('input[name="' + field.name + '"]');
                                    var checked = Array.from(group).some(function (r) { return r.checked; });
                                    var required = field.name === "vehicle" || field.name === "use_type" || field.name === "timeline" || field.name === "preferred_date" || field.name === "time_slot" || (field.name === "fleet_size" && businessPanel && !businessPanel.classList.contains("hidden"));
                                    if (!checked && required) { ok = false; group[0].reportValidity(); }
                                    return;
                                }
                                if (!field.checkValidity()) { ok = false; field.reportValidity(); }
                            });
                            return ok;
                        }

                        next.addEventListener("click", function () {
                            if (current < 4) {
                                if (valid(current)) show(current + 1);
                            } else {
                                form.submit();
                            }
                        });

                        back.addEventListener("click", function () { show(current - 1); });
                        gotos.forEach(function (button, i) { button.addEventListener("click", function () { show(i + 1); }); });

                        form.querySelectorAll('input[name="use_type"]').forEach(function (input) {
                            input.addEventListener("change", function () {
                                if (!businessPanel) return;
                                businessPanel.classList.toggle("hidden", input.value !== "business" || !input.checked);
                            });
                        });

                        function updateSummary() {
                            var value = function (key, text) {
                                var el = form.querySelector('[data-summary="' + key + '"]');
                                if (el) el.textContent = text || "-";
                            };
                            var checked = function (name) { return form.querySelector('input[name="' + name + '"]:checked'); };
                            var vehicle = checked("vehicle");
                            var use = checked("use_type");
                            var timeline = checked("timeline");
                            var date = checked("preferred_date");
                            var slot = checked("time_slot");
                            var company = form.querySelector('[name="company_name"]');
                            var fleet = checked("fleet_size");
                            var name = form.querySelector('[name="full_name"]');
                            var phone = form.querySelector('[name="phone"]');

                            value("vehicle", vehicle && vehicle.dataset.name);
                            var useText = use ? (use.value === "business" ? "Business" : "Personal") : "";
                            if (useText && use.value === "business") {
                                if (company && company.value.trim()) useText += " / " + company.value.trim();
                                if (fleet) useText += " / " + fleet.parentElement.textContent.trim();
                            }
                            value("use", useText);
                            value("buying", timeline && timeline.dataset.label);
                            value("when", date ? (date.dataset.label + (slot ? ", " + slot.dataset.label : "")) : "");
                            value("name", name && name.value.trim());
                            value("phone", phone && phone.value.trim());

                            var image = form.querySelector("[data-summary-image]");
                            var placeholder = form.querySelector("[data-summary-placeholder]");
                            var panel = form.querySelector("[data-summary-panel]");
                            if (vehicle) {
                                var tile = vehicle.closest("label");
                                var tileImg = tile && tile.querySelector("img");
                                image.src = tileImg ? tileImg.src : "";
                                image.alt = vehicle.dataset.name || "";
                                image.classList.toggle("hidden", !tileImg);
                                placeholder.classList.add("hidden");
                                panel.style.background = "#ffffff";
                            } else {
                                image.classList.add("hidden");
                                placeholder.classList.remove("hidden");
                                panel.style.background = "#1c3327";
                            }
                        }

                        form.addEventListener("input", updateSummary);
                        form.addEventListener("change", updateSummary);
                        updateSummary();
                    })();
                </script>
            @endif
        </div>
    </section>

    @include('public.partials.faq-section', [
        'title' => 'Before you come in',
        'items' => [
            'Does a test drive cost anything?' => 'No. Test drives are free and come with no obligation to buy.',
            'How long does it take?' => 'About 30 minutes with a Kaypee product specialist, including time for your questions.',
            'What should I bring?' => 'A valid driving licence. If you are looking at a business vehicle, bring an idea of your daily routes and loads.',
            'What happens after I book?' => 'Our team calls you within one working day to confirm the time. If you need to change it, just call us.',
        ],
    ])
@endsection
