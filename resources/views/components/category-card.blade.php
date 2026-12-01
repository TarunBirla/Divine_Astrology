@props([
    'category' => null,
    'name' => 'Category',
    'url' => '#',
    'image' => null,
    'subtitle' => null,
])

@php
    if ($category) {
        $name = $category->name;
        $url = route('categories.show', $category->slug);
        $image = $category->image ? asset('storage/' . $category->image) : null;
        $subtitle = $category->description ?? ($category->products_count ? $category->products_count . ' curated pieces' : null);
    }
@endphp

<a href="{{ $url }}" class="card-luxury group overflow-hidden block">
    <div class="aspect-[4/3] bg-gradient-to-br from-ivory-soft via-ivory to-sage/40 overflow-hidden relative">
        @if ($image)
            <img src="{{ $image }}" alt="{{ $name }}" loading="lazy" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
        @else
            <div class="h-full w-full flex items-center justify-center">
                <div class="h-14 w-14 rounded-full bg-white/85 border border-champagne/30 flex items-center justify-center text-champagne-dark shadow-sm group-hover:scale-110 transition">
                    <i data-lucide="gem" class="w-6 h-6"></i>
                </div>
            </div>
        @endif
    </div>
    <div class="p-4 text-center">
        <h3 class="font-serif text-lg font-semibold text-celestial group-hover:text-champagne-dark transition">{{ $name }}</h3>
        @if ($subtitle)
            <p class="mt-1 text-xs text-ink-muted line-clamp-2">{{ $subtitle }}</p>
        @endif
    </div>
</a>
