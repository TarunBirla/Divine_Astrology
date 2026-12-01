@props([
    'items' => [],
])

<nav aria-label="Breadcrumb" class="flex items-center flex-wrap gap-2 text-xs text-ink-muted">
    <a href="{{ route('home') }}" class="hover:text-celestial transition">Home</a>
    @foreach ($items as $item)
        <span class="text-ivory-deep">/</span>
        @if (!empty($item['url']) && !$loop->last)
            <a href="{{ $item['url'] }}" class="hover:text-celestial transition">{{ $item['label'] }}</a>
        @else
            <span class="text-celestial font-medium">{{ $item['label'] }}</span>
        @endif
    @endforeach
</nav>
