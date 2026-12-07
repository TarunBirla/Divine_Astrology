@props([
    'product' => null,
    'title' => 'Sacred Product',
    'url' => '#',
    'image' => null,
    'price' => 0,
    'comparePrice' => null,
    'rating' => null,
    'badge' => null,
])

@php
    if ($product) {
        $title = $product->name;
        $url = route('product.show', $product->slug);
        $image = $product->primaryImage?->url;
        $thumbImage = $product->primaryImage?->thumb_url ?: $image;
        $price = (float) $product->price;
        $comparePrice = $product->compare_at_price ? (float) $product->compare_at_price : null;
        $rating = $product->rating_average > 0 ? $product->rating_average : null;
        $badge = $product->is_bestseller ? 'Bestseller' : ($product->is_new_arrival ? 'New' : null);
        $slug = $product->slug;
        $categoryName = $product->category?->name;
    } else {
        $thumbImage = \App\Models\ProductImage::resolveThumbUrl($image) ?: $image;
        $slug = null;
        $categoryName = null;
    }

    $symbol = config('divine.currency_symbol', '₹');
    $discount = ($comparePrice && $comparePrice > $price)
        ? round((($comparePrice - $price) / $comparePrice) * 100)
        : null;
@endphp

<article class="card-luxury da-card-hover group overflow-hidden flex flex-col reveal">
    <div class="relative aspect-[4/5] bg-gradient-to-br from-ivory-soft via-ivory to-sage/40 overflow-hidden">
        <a href="{{ $url }}" class="block h-full w-full">
            @if ($image)
                <img
                    src="{{ $thumbImage }}"
                    @if ($thumbImage && $thumbImage !== $image)
                        srcset="{{ $thumbImage }} 480w, {{ $image }} 1000w"
                        sizes="(max-width: 640px) 46vw, 280px"
                    @endif
                    width="480"
                    height="600"
                    alt="{{ $title }}"
                    loading="lazy"
                    class="h-full w-full object-cover da-card-img"
                >
            @else
                <div class="h-full w-full flex flex-col items-center justify-center p-6 text-center">
                    <div class="h-16 w-16 rounded-full bg-white/80 border border-champagne/30 flex items-center justify-center text-champagne-dark shadow-sm group-hover:scale-110 transition">
                        <i data-lucide="sparkles" class="w-7 h-7"></i>
                    </div>
                    @if ($categoryName)
                        <span class="mt-3 text-[11px] uppercase tracking-[0.18em] text-ink-subtle">{{ $categoryName }}</span>
                    @endif
                </div>
            @endif
        </a>

        <div class="absolute top-3 left-3 flex flex-col gap-1.5">
            @if ($discount)
                <x-badge variant="celestial">-{{ $discount }}%</x-badge>
            @elseif ($badge)
                <x-badge variant="gold">{{ $badge }}</x-badge>
            @endif
        </div>

        @if ($slug)
            <div class="absolute top-3 right-3 flex flex-col gap-2 opacity-90 sm:opacity-0 sm:group-hover:opacity-100 transition">
                <button
                    type="button"
                    @click="openQuickView('{{ $slug }}')"
                    class="h-9 w-9 rounded-full bg-white/95 text-celestial shadow-sm flex items-center justify-center hover:bg-celestial hover:text-white transition"
                    title="Quick View"
                >
                    <i data-lucide="search" class="w-4 h-4"></i>
                </button>
                @auth
                    <form method="POST" action="{{ route('wishlist.toggle') }}">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <button
                            type="submit"
                            class="h-9 w-9 rounded-full bg-white/95 text-celestial shadow-sm flex items-center justify-center hover:bg-celestial hover:text-white transition"
                            title="Save to Wishlist"
                        >
                            <i data-lucide="heart" class="w-4 h-4"></i>
                        </button>
                    </form>
                @else
                    <a
                        href="{{ route('login') }}"
                        class="h-9 w-9 rounded-full bg-white/95 text-celestial shadow-sm flex items-center justify-center hover:bg-celestial hover:text-white transition"
                        title="Sign in to Wishlist"
                    >
                        <i data-lucide="heart" class="w-4 h-4"></i>
                    </a>
                @endauth
            </div>
        @endif
    </div>

    <div class="p-4 flex-1 flex flex-col justify-between gap-3">
        <div>
            @if ($rating)
                <div class="flex items-center gap-1 text-xs text-champagne-dark mb-1">
                    <i data-lucide="star" class="w-3.5 h-3.5 fill-champagne stroke-champagne"></i>
                    <span>{{ number_format((float) $rating, 1) }}</span>
                </div>
            @endif
            <h3 class="font-serif text-lg font-semibold text-celestial line-clamp-2">
                <a href="{{ $url }}" class="hover:text-champagne-dark transition">{{ $title }}</a>
            </h3>
        </div>

        <div class="flex items-center justify-between gap-2 pt-2 border-t border-ivory-deep/60">
            <div class="flex items-baseline gap-2">
                <span class="text-base font-semibold text-celestial">{{ $symbol }}{{ number_format((float) $price, 0) }}</span>
                @if ($comparePrice && $comparePrice > $price)
                    <span class="text-xs text-ink-subtle line-through">{{ $symbol }}{{ number_format((float) $comparePrice, 0) }}</span>
                @endif
            </div>
            @if ($product)
                <button
                    type="button"
                    @click="$store.cartDrawer.add({{ $product->id }}, null, 1)"
                    class="rounded-full bg-sage/60 px-3 py-1.5 text-xs font-semibold text-celestial hover:bg-celestial hover:text-white transition"
                >
                    Add
                </button>
            @else
                <a href="{{ $url }}" class="rounded-full bg-sage/60 px-3 py-1.5 text-xs font-semibold text-celestial hover:bg-celestial hover:text-white transition">
                    View
                </a>
            @endif
        </div>
    </div>
</article>
