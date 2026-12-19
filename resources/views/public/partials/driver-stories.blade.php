@props(['stories', 'kicker' => 'Driver stories', 'title', 'sectionClass' => 'px-5 py-6 sm:px-10'])
@if ($stories->isNotEmpty())
    <section class="{{ $sectionClass }}" aria-label="Driver stories">
        <div class="mx-auto max-w-[1600px] rounded-[2rem] bg-[#0f1f17] px-6 py-14 text-white sm:px-12 sm:py-20">
            <p class="text-xs font-bold tracking-[0.25em] text-white/60 uppercase">{{ $kicker }}</p>
            <h2 class="mt-3 font-display text-5xl leading-[0.9] text-balance uppercase sm:text-7xl">{!! $title !!}</h2>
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
                                    <span class="grid size-11 shrink-0 place-items-center rounded-full bg-[#d7f75b] font-display text-lg text-[#0f1f17]">{{ collect(explode(' ', $story->name))->take(2)->map(fn ($part) => mb_substr($part, 0, 1))->implode('') }}</span>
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
