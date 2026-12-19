@props(['title', 'items' => []])
<section class="px-5 py-20 sm:px-10">
    <div class="mx-auto grid max-w-[1600px] gap-10 md:grid-cols-[1fr_2fr]">
        <div>
            <p class="text-xs font-bold tracking-[0.25em] text-muted-foreground uppercase">Questions</p>
            <h2 class="mt-2 font-display text-4xl leading-none uppercase sm:text-5xl">{{ $title }}</h2>
        </div>
        <div class="divide-y border-y">
            @foreach ($items as $question => $answer)
                <details class="group" name="faq">
                    <summary class="flex list-none items-center justify-between gap-4 py-5 text-left text-lg font-semibold">
                        {{ $question }}
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-down shrink-0 transition-transform group-open:rotate-180" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                    </summary>
                    <p class="pb-5 text-base text-muted-foreground">{{ $answer }}</p>
                </details>
            @endforeach
        </div>
    </div>
</section>
