@extends('layouts.public')

@section('title', 'Contact | Kaypee Motors')
@section('description', 'Call, email or visit Kaypee Motors at Tirdo Complex, Kimweri Avenue, Msasani, Dar es Salaam, Tanzania 14111. Open 9.00 am - 9.00 pm.')

@section('content')
    @php $contact = config('site.contact'); @endphp

    @component('public.partials.page-hero', ['kicker' => 'Contact', 'title' => 'Talk to Kaypee'])
        <p class="max-w-2xl text-lg text-muted-foreground sm:text-xl">Questions about a vehicle, a fleet order or a test drive? Call, email or visit our team in Msasani.</p>
    @endcomponent

    <section id="contact" aria-label="Contact" class="px-5 py-28 sm:px-10">
        <div class="mx-auto grid max-w-[1600px] gap-12 lg:grid-cols-2">
            <div>
                <p class="text-xs font-bold tracking-[0.25em] text-muted-foreground uppercase">Get in touch</p>
                <h2 class="mt-2 font-display text-6xl leading-[0.9] uppercase sm:text-8xl">Ready to<br>go electric?</h2>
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

    <section aria-label="Map" class="px-5 sm:px-10">
        <div class="mx-auto max-w-[1600px] overflow-hidden rounded-[2rem] ring-1 ring-border">
            <iframe class="h-[420px] w-full border-0" loading="lazy" title="Map showing Kaypee Motors at {{ $contact['address'] }}" src="https://www.google.com/maps?q={{ urlencode($contact['address']) }}&output=embed"></iframe>
        </div>
    </section>

    @include('public.partials.faq-section', [
        'title' => 'Good to know',
        'items' => [
            'Can I see the vehicles in person?' => 'Yes. Visit our showroom at Tirdo Complex in Msasani during opening hours, or book a test drive so a specialist is ready for you.',
            'Do you supply fleets for businesses?' => 'Yes. Tell us about your routes, loads and number of vehicles and our team will put together a fleet proposal.',
            'Where can I get service and parts?' => 'Our Dar es Salaam team handles service and parts support for every Kaypee vehicle.',
            'How do I get a price?' => 'Prices are given on request while we confirm final specifications. Call or email us and we will send you current pricing.',
        ],
    ])
@endsection
