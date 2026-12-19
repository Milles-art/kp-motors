<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('site.name'))</title>
    <meta name="description" content="@yield('description', config('site.tagline'))">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:site_name" content="{{ config('site.name') }}">
    <meta property="og:type" content="@yield('og-type', 'website')">
    <meta property="og:title" content="@yield('title', config('site.name'))">
    <meta property="og:description" content="@yield('description', config('site.tagline'))">
    <meta property="og:url" content="{{ url()->current() }}">
    @hasSection('og-image')
        <meta property="og:image" content="@yield('og-image')">
    @endif
    <meta name="twitter:card" content="summary_large_image">
    <link rel="icon" href="/favicon.ico">
    <link rel="stylesheet" href="/fonts/fonts.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script>
        (function () {
            try {
                var t = localStorage.getItem("kp-theme");
                if (t === "dark") { document.documentElement.classList.add("dark"); }
            } catch (e) {}
        })();
    </script>
    @stack('head')
</head>
<body>
<div class="flex min-h-screen flex-col overflow-x-clip">
    @include('public.partials.header')

    <main class="flex-1">
        @yield('content')
    </main>

    @include('public.partials.footer')
</div>
@stack('scripts')
</body>
</html>
