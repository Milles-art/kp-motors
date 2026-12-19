@extends('admin.layout')

@section('title', 'Admin sign in | Kaypee Motors')

@section('content')
    <div class="mx-auto max-w-md py-10">
        <p class="text-xs font-bold tracking-[0.25em] text-muted-foreground uppercase">Staff only</p>
        <h1 class="mt-2 font-display text-5xl leading-none uppercase">Sign in</h1>
        <p class="mt-3 text-muted-foreground">Use your Kaypee staff account to see test-drive requests.</p>

        <form method="POST" action="{{ route('admin.login.store') }}" class="mt-8 space-y-4 rounded-2xl border bg-card p-6">
            @csrf
            <label class="block text-sm font-semibold">Email
                <input name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="email" class="mt-1 h-11 w-full rounded-xl border border-input bg-background px-4">
                @error('email') <span class="mt-1 block text-sm font-medium text-destructive">{{ $message }}</span> @enderror
            </label>
            <label class="block text-sm font-semibold">Password
                <input name="password" type="password" required autocomplete="current-password" class="mt-1 h-11 w-full rounded-xl border border-input bg-background px-4">
                @error('password') <span class="mt-1 block text-sm font-medium text-destructive">{{ $message }}</span> @enderror
            </label>
            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="remember" value="1" class="size-4 rounded border-input">
                Remember me
            </label>
            <button type="submit" class="inline-flex w-full items-center justify-center rounded-full bg-accent px-6 py-3 text-sm font-bold tracking-wider text-accent-foreground uppercase transition-transform hover:-translate-y-0.5">Sign in</button>
        </form>
    </div>
@endsection
