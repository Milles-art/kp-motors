@php $contact = config('site.contact'); @endphp
<footer class="bg-[#0f1f17] px-5 pt-16 pb-8 text-white sm:px-10">
    <div class="mx-auto max-w-[1600px]">
        <div class="flex flex-col gap-8 border-b border-white/15 pb-12 md:flex-row md:items-end md:justify-between">
            <h2 class="max-w-xl font-display text-5xl leading-[0.9] uppercase sm:text-6xl">Drive electric. <span class="text-[#d7f75b]">Drive local.</span></h2>
            <a class="inline-flex w-fit items-center gap-2 rounded-full bg-[#d7f75b] px-7 py-4 text-sm font-bold tracking-wider text-[#0f1f17] uppercase transition-transform hover:-translate-y-0.5" href="{{ route('public.testDrive') }}">
                Book a test drive
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-up-right" aria-hidden="true"><path d="M7 7h10v10"/><path d="M7 17 17 7"/></svg>
            </a>
        </div>

        <div class="grid gap-10 py-12 sm:grid-cols-2 lg:grid-cols-4">
            <div>
                <p class="text-xs font-bold tracking-[0.25em] text-white/50 uppercase">Explore</p>
                <ul class="mt-4 space-y-2">
                    @foreach (config('site.nav') as $item)
                        <li><a class="text-white/80 transition-colors hover:text-[#d7f75b]" href="{{ route($item['route']) }}">{{ $item['label'] }}</a></li>
                    @endforeach
                    <li><a class="text-white/80 transition-colors hover:text-[#d7f75b]" href="{{ route('public.testDrive') }}">Test drive</a></li>
                </ul>
            </div>
            <div>
                <p class="text-xs font-bold tracking-[0.25em] text-white/50 uppercase">Talk to us</p>
                <ul class="mt-4 space-y-2">
                    <li><a class="text-white/80 transition-colors hover:text-[#d7f75b]" href="{{ $contact['phone_href'] }}">{{ $contact['phone'] }}</a></li>
                    <li><a class="break-all text-white/80 transition-colors hover:text-[#d7f75b]" href="mailto:{{ $contact['email'] }}">{{ $contact['email'] }}</a></li>
                </ul>
            </div>
            <div>
                <p class="text-xs font-bold tracking-[0.25em] text-white/50 uppercase">Visit</p>
                <p class="mt-4 max-w-xs text-white/80">{{ $contact['address'] }}</p>
                <p class="mt-2 text-white/60">Open {{ $contact['hours'] }}</p>
            </div>
            <div>
                <p class="text-xs font-bold tracking-[0.25em] text-white/50 uppercase">Follow</p>
                <ul class="mt-4 space-y-2">
                    <li><a class="text-white/80 transition-colors hover:text-[#d7f75b]" href="{{ $contact['instagram'] }}" target="_blank" rel="noopener noreferrer">Instagram</a></li>
                    <li><a class="text-white/80 transition-colors hover:text-[#d7f75b]" href="{{ $contact['x'] }}" target="_blank" rel="noopener noreferrer">X</a></li>
                </ul>
            </div>
        </div>

        <p class="font-display text-[18vw] leading-[0.8] uppercase lg:text-[13vw]">Kaypee<span class="text-[#d7f75b]">.</span></p>

        <div class="flex flex-col gap-2 border-t border-white/15 pt-6 text-sm text-white/60 sm:flex-row sm:justify-between">
            <p>© {{ now()->year }} Kaypee Motors Limited. All rights reserved.</p>
            <p>Designed and built in Tanzania.</p>
        </div>
    </div>
</footer>
