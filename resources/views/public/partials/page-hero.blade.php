@props(['kicker', 'title'])
<section class="relative overflow-hidden px-5 pt-32 pb-12 sm:px-10 sm:pt-40">
    <div class="pointer-events-none absolute inset-0 grid grid-cols-4 sm:grid-cols-6" aria-hidden="true">
        @for ($i = 0; $i < 6; $i++)
            <div class="border-r border-foreground/[0.06] {{ $i >= 4 ? 'hidden sm:block' : '' }}"></div>
        @endfor
    </div>
    <div class="relative mx-auto max-w-[1600px]">
        <p class="text-xs font-bold tracking-[0.25em] text-muted-foreground uppercase">{{ $kicker }}</p>
        <h1 class="mt-3 font-display text-[clamp(3.5rem,11vw,11rem)] leading-[0.85] text-balance uppercase">{{ $title }}</h1>
        @if (! $slot->isEmpty())
            <div class="mt-6">{{ $slot }}</div>
        @endif
    </div>
</section>
