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
        $image = $category->image_url;
        $subtitle = $category->description ?? ($category->products_count ? $category->products_count . ' curated pieces' : null);
    }
@endphp

<a href="{{ $url }}" class="card-luxury da-card-hover reveal group overflow-hidden block">
    <div class="aspect-[4/3] bg-gradient-to-br from-ivory-soft via-ivory to-sage/40 overflow-hidden relative">
        @if ($image)
            @php $thumbImg = \App\Models\ProductImage::resolveThumbUrl($image) ?: $image; @endphp
            <img
                src="{{ $thumbImg }}"
                @if ($thumbImg !== $image)
                    srcset="{{ $thumbImg }} 480w, {{ $image }} 1000w"
                    sizes="(max-width: 640px) 46vw, 300px"
                @endif
                width="480"
                height="360"
                alt="{{ $name }}"
                loading="lazy"
                class="h-full w-full object-cover da-card-img"
            >
        @else
            <div class="h-full w-full flex items-center justify-center">
                <div class="icon-hover-pop h-14 w-14 rounded-full bg-white/85 border border-champagne/30 flex items-center justify-center text-champagne-dark shadow-sm">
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
