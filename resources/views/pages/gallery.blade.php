@extends('layouts.app')

@section('title', 'Sanctuary Gallery — Crystal ऊर्जा')
@section('meta_description', 'Explore curated Crystal ऊर्जा photography: natural healing crystals, Rudraksha malas, Lal Kitab study, candle rituals & crystal gift boxes.')

@section('content')
    @php
        $lightboxPayload = $items->values()->map(fn ($item) => [
            'title' => $item->title,
            'category' => $item->category,
            'caption' => $item->caption,
            'image' => $item->image_url,
            'alt' => $item->alt_text ?: $item->title,
        ]);
    @endphp

    <div
        x-data="{
            items: @js($lightboxPayload),
            open: false,
            index: 0,
            openAt(i) {
                if (!this.items.length) return;
                this.index = i;
                this.open = true;
            },
            next() {
                if (!this.items.length) return;
                this.index = (this.index + 1) % this.items.length;
            },
            prev() {
                if (!this.items.length) return;
                this.index = (this.index - 1 + this.items.length) % this.items.length;
            },
            get current() {
                return this.items[this.index] || null;
            }
        }"
        @keydown.escape.window="open = false"
        @keydown.arrow-right.window="if (open) next()"
        @keydown.arrow-left.window="if (open) prev()"
    >
        {{-- 1. Header Band with Dynamic Category Filters --}}
        <section class="bg-lavender-band section-band-compact border-b border-[#E6DCEB]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <x-breadcrumb :items="[['label' => 'Gallery']]" />

                <div class="mt-6 text-center max-w-3xl mx-auto">
                    <span class="eyebrow-label justify-center">
                        <i data-lucide="image" class="w-3.5 h-3.5"></i>
                        Visual Sanctuary &bull; {{ $items->count() }} Curated Frames
                    </span>
                    <h1 class="mt-3 font-serif text-4xl sm:text-5xl lg:text-6xl font-medium text-ink">

                        Crystal ऊर्जा Gallery
                    </h1>
                    <p class="mt-3 text-sm sm:text-base text-ink-muted leading-relaxed">
                        A glimpse into our natural crystal collections, sacred Vedic consultation desk, mindful healing rituals, and bespoke keepsake gifting.
                    </p>

                    @if ($categories->isNotEmpty())
                        <div class="mt-7 flex flex-wrap items-center justify-center gap-2">
                            <a
                                href="{{ route('gallery.index') }}"
                                class="rounded-full px-4 py-1.5 text-xs font-semibold transition {{ $activeCategory === '' ? 'bg-[#5B3A62] text-white shadow-sm' : 'bg-white text-ink border border-[#E6DCEB] hover:border-[#C8A46B]' }}"
                            >
                                All ({{ $activeCategory === '' ? $items->count() : 'All' }})
                            </a>
                            @foreach ($categories as $cat)
                                <a
                                    href="{{ route('gallery.index', ['category' => $cat]) }}"
                                    class="rounded-full px-4 py-1.5 text-xs font-semibold transition {{ $activeCategory === $cat ? 'bg-[#5B3A62] text-white shadow-sm' : 'bg-white text-ink border border-[#E6DCEB] hover:border-[#C8A46B]' }}"
                                >
                                    {{ $cat }}
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </section>

        {{-- 2. Dynamic Responsive Gallery Grid --}}
        <section class="bg-cream-band section-band">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                @if ($items->isNotEmpty())
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8" data-reveal-stagger>
                        @foreach ($items as $idx => $item)
                            <figure class="da-card-hover reveal group bg-white border border-[#E6DCEB] overflow-hidden shadow-card flex flex-col justify-between {{ $idx === 0 && $items->count() >= 7 ? 'lg:col-span-2' : '' }}">
                                <button
                                    type="button"
                                    @click="openAt({{ $idx }})"
                                    class="relative block w-full overflow-hidden bg-[#2C1633] text-left focus:outline-none cursor-zoom-in"
                                    aria-label="Preview {{ $item->title }}"
                                >
                                    <div class="{{ $idx === 0 && $items->count() >= 7 ? 'aspect-[16/9] sm:aspect-[2/1]' : 'aspect-[4/3]' }} w-full overflow-hidden">
                                        @php $galleryThumb = \App\Models\ProductImage::resolveThumbUrl($item->image_path) ?: $item->image_url; @endphp
                                        <img
                                            src="{{ $galleryThumb }}"
                                            @if ($galleryThumb !== $item->image_url)
                                                srcset="{{ $galleryThumb }} 640w, {{ $item->image_url }} 1200w"
                                                sizes="(max-width: 640px) 92vw, (max-width: 1024px) 46vw, 420px"
                                            @endif
                                            width="640"
                                            height="480"
                                            alt="{{ $item->alt_text ?: $item->title }}"
                                            loading="lazy"
                                            class="h-full w-full object-cover da-card-img"
                                        >
                                    </div>
                                    <span class="absolute top-3.5 left-3.5 inline-flex items-center gap-1 rounded-full bg-white/95 px-3 py-1 text-[10px] font-semibold uppercase tracking-[0.18em] text-[#5B3A62] shadow-sm">
                                        {{ $item->category }}
                                    </span>
                                </button>

                                <figcaption class="p-5 sm:p-6 flex-1 flex flex-col justify-between">
                                    <div>
                                        <h2 class="font-serif text-xl sm:text-2xl font-medium text-ink group-hover:text-[#5B3A62] transition">
                                            {{ $item->title }}
                                        </h2>
                                        @if ($item->caption)
                                            <p class="mt-2 text-xs sm:text-sm leading-relaxed text-ink-muted">
                                                {{ $item->caption }}
                                            </p>
                                        @endif
                                    </div>
                                    <button
                                        type="button"
                                        @click="openAt({{ $idx }})"
                                        class="mt-4 inline-flex items-center gap-1.5 text-xs font-semibold text-[#5B3A62] hover:text-[#A68249] transition w-fit"
                                    >
                                        View Full Image &rarr;
                                    </button>
                                </figcaption>
                            </figure>
                        @endforeach
                    </div>
                @else
                    <x-empty-state
                        icon="image"
                        title="No gallery photographs found"
                        message="Gallery items can be added and curated anytime from the Admin Console."
                        actionLabel="View All Photos"
                        :actionUrl="route('gallery.index')"
                    />
                @endif
            </div>
        </section>

        {{-- 3. Bottom CTA --}}
        <section class="bg-lavender-cta py-16 text-center px-4">
            <div class="max-w-2xl mx-auto reveal">
                <span class="eyebrow-label justify-center">Curated With Intention</span>
                <h2 class="mt-3 font-serif text-3xl sm:text-5xl font-medium text-ink">
                    Bring serene crystal energy into your space
                </h2>
                <p class="mt-3 text-sm text-ink-muted">Explore handcrafted bracelets and clusters, or verify our official credentials.</p>
                <div class="mt-7 flex flex-col sm:flex-row justify-center gap-3">
                    <a href="{{ route('shop') }}" class="btn-primary btn-shimmer btn-cta-glow px-8 py-3.5 text-sm inline-flex items-center justify-center gap-2">
                        Explore Sanctuary Shop &rarr;
                    </a>
                    <a href="{{ route('certificates.index') }}" class="btn-secondary btn-shimmer px-6 py-3.5 text-sm inline-flex items-center justify-center gap-2">
                        View Certificates
                    </a>
                </div>
            </div>
        </section>

        {{-- Interactive Lightbox Modal --}}
        <div
            x-show="open"
            x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-8 bg-[#1F1024]/90 backdrop-blur-sm"
            @click.self="open = false"
        >
            <template x-if="current">
                <div class="relative w-full max-w-4xl rounded-2xl bg-white p-4 sm:p-6 shadow-2xl border border-[#C8A46B]/40">
                    <div class="flex items-start justify-between gap-4 pb-3 border-b border-[#EAE0F0]">
                        <div>
                            <span class="text-[10px] font-semibold uppercase tracking-[0.2em] text-[#A68249]" x-text="current.category"></span>
                            <h3 class="font-serif text-xl sm:text-2xl font-medium text-[#5B3A62]" x-text="current.title"></h3>
                        </div>
                        <button
                            type="button"
                            @click="open = false"
                            class="p-2 rounded-full hover:bg-lavender-band text-[#5B3A62] transition"
                            aria-label="Close lightbox"
                        >
                            <i data-lucide="x" class="w-5 h-5"></i>
                        </button>
                    </div>

                    <div class="relative mt-4 bg-[#FAF7F2] rounded-xl overflow-hidden flex items-center justify-center max-h-[68vh]">
                        <img :src="current.image" :alt="current.alt" width="800" height="600" class="max-h-[66vh] w-auto object-contain">

                        <button
                            type="button"
                            @click="prev()"
                            x-show="items.length > 1"
                            class="absolute left-3 top-1/2 -translate-y-1/2 h-10 w-10 rounded-full bg-white/90 text-[#5B3A62] shadow hover:bg-white flex items-center justify-center"
                            aria-label="Previous photo"
                        >
                            <i data-lucide="chevron-left" class="w-5 h-5"></i>
                        </button>
                        <button
                            type="button"
                            @click="next()"
                            x-show="items.length > 1"
                            class="absolute right-3 top-1/2 -translate-y-1/2 h-10 w-10 rounded-full bg-white/90 text-[#5B3A62] shadow hover:bg-white flex items-center justify-center"
                            aria-label="Next photo"
                        >
                            <i data-lucide="chevron-right" class="w-5 h-5"></i>
                        </button>
                    </div>

                    <div class="mt-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs text-ink-muted">
                        <p x-text="current.caption"></p>
                        <span class="font-mono text-[11px] text-[#5B3A62] shrink-0" x-text="(index + 1) + ' / ' + items.length"></span>
                    </div>
                </div>
            </template>
        </div>
    </div>
@endsection
