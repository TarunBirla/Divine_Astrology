@props([
    'variant' => 'sage',
])

@php
    $styles = [
        'sage' => 'bg-sage text-celestial border-sage-muted',
        'gold' => 'bg-champagne/15 text-champagne-dark border-champagne/30',
        'celestial' => 'bg-celestial text-white border-celestial',
        'danger' => 'bg-red-50 text-red-700 border-red-200',
        'neutral' => 'bg-ivory-soft text-ink-muted border-ivory-deep',
    ][$variant] ?? 'bg-sage text-celestial border-sage-muted';
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1 rounded-full border px-2.5 py-0.5 text-[11px] font-semibold tracking-wide {$styles}"]) }}>
    {{ $slot }}
</span>
