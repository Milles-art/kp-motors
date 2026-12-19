@php
    $styles = [
        'new' => 'bg-accent text-accent-foreground',
        'contacted' => 'bg-sky-100 text-sky-800',
        'scheduled' => 'bg-amber-100 text-amber-900',
        'completed' => 'bg-primary text-primary-foreground',
        'lost' => 'bg-muted text-muted-foreground line-through',
    ];
    $labels = ['new' => 'New', 'contacted' => 'Contacted', 'scheduled' => 'Scheduled', 'completed' => 'Completed', 'lost' => 'Lost'];
@endphp
<span class="inline-flex rounded-full px-2.5 py-1 text-[11px] font-bold tracking-wide uppercase {{ $styles[$status] ?? '' }}">{{ $labels[$status] ?? $status }}</span>
