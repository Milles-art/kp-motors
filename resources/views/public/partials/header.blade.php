<header class="fixed inset-x-0 top-0 z-50 px-3 pt-3 sm:px-5" data-site-header>
    <div class="mx-auto flex h-16 max-w-[1600px] items-center justify-between rounded-2xl px-3 transition-all duration-300 sm:px-5" data-header-bar>
        <a href="{{ route('public.home') }}" class="inline-flex h-10 items-center rounded-xl bg-[#0f1f17] px-4 font-display text-lg tracking-wider text-white uppercase" aria-label="Kaypee Motors home">
            Kaypee <span class="ml-1 text-[#d7f75b]">Motors</span>
        </a>

        <nav class="hidden items-center gap-1 md:flex" aria-label="Main">
            @foreach (config('site.nav') as $item)
                @php $active = request()->routeIs($item['route']); @endphp
                <a href="{{ route($item['route']) }}" class="rounded-full px-4 py-2 text-sm font-semibold tracking-wider uppercase text-foreground/75 transition-colors hover:bg-secondary hover:text-foreground {{ $active ? 'bg-secondary text-foreground' : '' }}" @if ($active) aria-current="page" @endif>{{ $item['label'] }}</a>
            @endforeach
        </nav>

        <div class="flex items-center gap-2">
            <a href="{{ route('public.testDrive') }}" class="hidden rounded-full bg-accent px-5 py-2.5 text-sm font-bold tracking-wider text-accent-foreground uppercase transition-transform hover:-translate-y-0.5 sm:inline-flex">Book a test drive</a>
            <button type="button" data-mobile-menu aria-controls="mobile-nav" aria-expanded="false" aria-label="Open menu" class="grid size-10 place-items-center rounded-full bg-primary text-primary-foreground md:hidden">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-menu" aria-hidden="true"><path d="M4 5h16"/><path d="M4 12h16"/><path d="M4 19h16"/></svg>
            </button>
        </div>
    </div>

    <div id="mobile-nav" class="mx-auto mt-2 hidden max-w-[1600px] rounded-2xl bg-background p-3 shadow-lg ring-1 ring-border md:hidden">
        <div class="flex flex-col">
            @foreach (config('site.nav') as $item)
                <a class="rounded-xl px-4 py-3 font-display text-2xl uppercase hover:bg-secondary" href="{{ route($item['route']) }}">{{ $item['label'] }}</a>
            @endforeach
            <a class="mt-2 rounded-xl bg-accent px-4 py-3 font-display text-2xl text-accent-foreground uppercase" href="{{ route('public.testDrive') }}">Book a test drive</a>
        </div>
    </div>
</header>
