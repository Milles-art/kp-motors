@extends('layouts.public')

@section('title', 'Our story | Kaypee Motors')
@section('description', 'How Kaypee Motors designs and builds electric vehicles in Tanzania, and what its drivers say.')

@section('content')
    @component('public.partials.page-hero', ['kicker' => 'Since 2019', 'title' => 'Built here, for here'])
        <p class="max-w-2xl text-lg text-muted-foreground sm:text-xl">{{ $intro }}</p>
    @endcomponent

    <div class="px-5 sm:px-10">
        <div class="mx-auto aspect-[21/9] max-w-[1600px] overflow-hidden rounded-[2rem]">
            <img src="/images/site/road.jpg" alt="Kaypee electric vehicle on a Dar es Salaam coastal road" class="size-full object-cover"/>
        </div>
    </div>

    <section aria-label="The Kaypee story" class="px-5 py-24 sm:px-10">
        <ol class="mx-auto max-w-[1600px] divide-y border-y">
            @foreach ($chapters as $chapter)
                <li class="kp-reveal grid gap-4 py-10 md:grid-cols-[120px_1fr_1.3fr] md:gap-10 md:py-14">
                    <span class="font-mono text-sm text-muted-foreground">{{ $chapter['number'] }}</span>
                    <h2 class="font-display text-4xl leading-none uppercase sm:text-6xl">{{ $chapter['title'] }}</h2>
                    <p class="max-w-2xl text-lg text-muted-foreground">{{ $chapter['body'] }}</p>
                </li>
            @endforeach
        </ol>
    </section>

    @include('public.partials.driver-stories', [
        'stories' => $stories,
        'sectionClass' => 'px-5 pt-0 pb-16 sm:px-10',
        'title' => 'Heard from the <span class="text-[#d7f75b]">road</span>',
    ])

    <section class="px-5 pb-24 sm:px-10">
        <div class="mx-auto flex max-w-[1600px] flex-col items-start justify-between gap-6 rounded-[2rem] bg-accent p-8 text-accent-foreground sm:flex-row sm:items-end sm:p-12">
            <h2 class="font-display text-5xl leading-[0.9] uppercase sm:text-7xl">Your story next?</h2>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('public.testDrive') }}" class="inline-flex items-center gap-2 rounded-full bg-[#0f1f17] px-6 py-3.5 text-sm font-bold tracking-wider text-white uppercase transition-transform hover:-translate-y-0.5">
                    Book a test drive
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                </a>
                <a href="{{ route('public.vehicles.index') }}" class="rounded-full bg-[#0f1f17]/10 px-6 py-3.5 text-sm font-bold tracking-wider uppercase transition-colors hover:bg-[#0f1f17]/20">See the vehicles</a>
            </div>
        </div>
    </section>
@endsection
