@props([
    'icon' => 'sparkles',
    'title' => 'Nothing here yet',
    'message' => 'Items will appear here once added.',
    'actionLabel' => null,
    'actionUrl' => null,
])

<div class="rounded-2xl border border-dashed border-ivory-deep bg-white/70 px-6 py-12 text-center">
    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-ivory-soft text-champagne-dark">
        <i data-lucide="{{ $icon }}" class="w-5 h-5"></i>
    </div>
    <h3 class="mt-4 font-serif text-xl font-semibold text-celestial">{{ $title }}</h3>
    <p class="mt-2 max-w-md mx-auto text-sm text-ink-muted">{{ $message }}</p>
    @if ($actionLabel && $actionUrl)
        <div class="mt-6">
            <a href="{{ $actionUrl }}" class="btn-primary">{{ $actionLabel }}</a>
        </div>
    @endif
</div>
