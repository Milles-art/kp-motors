<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>@yield('title', 'Staff desk | Kaypee Motors')</title>
    <link rel="icon" href="/favicon.ico">
    <link rel="stylesheet" href="/fonts/fonts.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-background text-foreground">
<header class="border-b bg-background/90 backdrop-blur">
    <div class="mx-auto flex h-16 w-full max-w-[1400px] items-center gap-4 px-5 sm:px-8">
        <a href="{{ auth()->check() ? route('admin.leads.index') : route('public.home') }}" class="font-display text-lg tracking-wide uppercase">Kaypee <span class="text-[#2fa866]">Staff</span></a>
        @auth
            <nav class="flex items-center gap-1" aria-label="Admin">
                <a href="{{ route('admin.leads.index') }}" class="rounded-full px-4 py-2 text-sm font-semibold tracking-wider uppercase {{ request()->routeIs('admin.leads.*') ? 'bg-secondary text-foreground' : 'text-muted-foreground hover:text-foreground' }}">Leads</a>
                <a href="{{ route('admin.vehicles.index') }}" class="rounded-full px-4 py-2 text-sm font-semibold tracking-wider uppercase {{ request()->routeIs('admin.vehicles.*') ? 'bg-secondary text-foreground' : 'text-muted-foreground hover:text-foreground' }}">Vehicles</a>
                <a href="{{ route('admin.stories.index') }}" class="rounded-full px-4 py-2 text-sm font-semibold tracking-wider uppercase {{ request()->routeIs('admin.stories.*') ? 'bg-secondary text-foreground' : 'text-muted-foreground hover:text-foreground' }}">Stories</a>
            </nav>
            <div class="ml-auto flex items-center gap-3">
                <span class="hidden text-sm text-muted-foreground sm:block">{{ auth()->user()->email }}</span>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="text-sm font-semibold tracking-wider uppercase hover:underline">Sign out</button>
                </form>
            </div>
        @endauth
    </div>
</header>

<main class="mx-auto w-full max-w-[1400px] px-5 py-10 sm:px-8">
    @if (auth()->check() && app()->isLocal() && config('kp_local_sso.directory'))
        <a href="http://127.0.0.1:5174/dashboard" class="mb-4 inline-flex items-center gap-2 text-sm font-semibold text-muted-foreground hover:text-foreground">
            <span aria-hidden="true">←</span> Back to KP Control
        </a>
    @endif

    @if (session('status'))
        <p class="mb-6 rounded-xl bg-[#d7f75b]/40 px-4 py-3 text-sm font-medium">{{ session('status') }}</p>
    @endif

    @if ($errors->any() && ! request()->routeIs('admin.stories.*'))
        <div class="mb-6 rounded-xl bg-destructive/10 px-4 py-3 text-sm text-destructive">
            <ul class="list-inside list-disc">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</main>
</body>
</html>
