@extends('layouts.app')

@section('title', 'Divine Astrology — Sacred Crystals, Rudraksha & Spiritual Luxury')

@section('content')
    @php $hero = $banners->first(); @endphp

    {{-- Hero Section --}}
    <section class="relative overflow-hidden bg-gradient-to-br from-ivory-soft via-ivory to-sage/40 border-b border-ivory-deep">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-24 lg:py-28">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <div class="lg:col-span-7">
                    <x-badge variant="gold">{{ $hero?->badge_text ?? 'Sacred Spiritual Luxury' }}</x-badge>
                    <h1 class="mt-5 font-serif text-4xl sm:text-6xl font-semibold leading-[1.06] text-celestial">
                        {{ $hero?->title ?? 'Authentic Crystals & Spiritual Jewels for Mindful Living' }}
                    </h1>
                    <p class="mt-6 text-base sm:text-lg leading-relaxed text-ink-muted max-w-2xl">
                        {{ $hero?->subtitle ?? 'Ethically sourced crystal bracelets, Nepalese Rudraksha, raw clusters, and luxury gift hampers—thoughtfully cleansed and curated for intention.' }}
                    </p>
                    <div class="mt-8 flex flex-wrap items-center gap-4">
                        <a href="{{ $hero?->button_url ?? route('shop') }}" class="btn-primary">
                            {{ $hero?->button_text ?? 'Explore Shop' }}
                        </a>
                        <a href="{{ route('meanings.index') }}" class="btn-secondary">Shop by Meaning</a>
                    </div>

                    <div class="mt-10 grid grid-cols-3 gap-6 pt-8 border-t border-ivory-deep/80 max-w-lg">
                        <div>
                            <p class="font-serif text-2xl font-semibold text-celestial">100%</p>
                            <p class="text-xs text-ink-muted mt-0.5">Natural Stones</p>
                        </div>
                        <div>
                            <p class="font-serif text-2xl font-semibold text-celestial">Cleansed</p>
                            <p class="text-xs text-ink-muted mt-0.5">Before Dispatch</p>
                        </div>
                        <div>
                            <p class="font-serif text-2xl font-semibold text-celestial">Pan-India</p>
                            <p class="text-xs text-ink-muted mt-0.5">Tracked Delivery</p>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-5">
                    <div class="relative rounded-3xl border border-champagne/30 bg-white/80 p-6 sm:p-8 shadow-luxury">
                        <div class="aspect-[4/5] rounded-2xl bg-gradient-to-br from-sage/50 via-ivory-soft to-champagne/20 flex flex-col items-center justify-center p-8 text-center overflow-hidden">
                            @if ($hero?->image_path)
                                <img src="{{ asset('storage/' . $hero->image_path) }}" alt="{{ $hero->title }}" class="h-full w-full object-cover rounded-xl">
                            @else
                                <div class="h-24 w-24 rounded-full bg-white shadow-card border border-champagne/40 flex items-center justify-center text-celestial">
                                    <i data-lucide="sparkles" class="w-10 h-10 text-champagne-dark"></i>
                                </div>
                                <h2 class="mt-6 font-serif text-2xl font-semibold text-celestial">Curated by Intention</h2>
                                <p class="mt-2 text-sm text-ink-muted max-w-xs">
                                    Pair Pyrite for focus, Rose Quartz for harmony, or Amethyst for serene evenings.
                                </p>
                                <a href="{{ route('crystals.index') }}" class="mt-6 text-xs font-semibold uppercase tracking-[0.2em] text-champagne-dark hover:text-celestial transition">
                                    Explore Crystal Guide &rarr;
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Explore by Category --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
            <div>
                <span class="text-xs font-semibold uppercase tracking-[0.2em] text-champagne-dark">Sacred Forms</span>
                <h2 class="mt-2 font-serif text-3xl sm:text-4xl font-semibold text-celestial">Explore by Category</h2>
            </div>
            <a href="{{ route('categories.index') }}" class="text-sm font-medium text-celestial hover:text-champagne-dark transition">
                View All Categories &rarr;
            </a>
        </div>

        @if ($categories->isNotEmpty())
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($categories as $category)
                    <x-category-card :category="$category" />
                @endforeach
            </div>
        @else
            <x-empty-state
                icon="gem"
                title="Curated categories coming soon"
                message="Explore our sacred catalog while new collections are being prepared."
                actionLabel="Explore Shop"
                :actionUrl="route('shop')"
            />
        @endif
    </section>

    {{-- Shop by Meaning / Intention --}}
    @if ($meanings->isNotEmpty())
        <section class="bg-ivory-soft border-y border-ivory-deep/80 py-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
                    <div>
                        <span class="text-xs font-semibold uppercase tracking-[0.2em] text-champagne-dark">Intention-Led Discovery</span>
                        <h2 class="mt-2 font-serif text-3xl sm:text-4xl font-semibold text-celestial">Shop by Meaning</h2>
                    </div>
                    <a href="{{ route('meanings.index') }}" class="text-sm font-medium text-celestial hover:text-champagne-dark transition">
                        Explore All Meanings &rarr;
                    </a>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
                    @foreach ($meanings as $meaning)
                        <a href="{{ route('meanings.show', $meaning->slug) }}" class="card-luxury p-5 text-center group hover:-translate-y-0.5">
                            <div class="mx-auto h-11 w-11 rounded-full bg-sage/60 flex items-center justify-center text-celestial group-hover:bg-celestial group-hover:text-white transition">
                                <i data-lucide="sparkles" class="w-5 h-5"></i>
                            </div>
                            <h3 class="mt-3 font-serif text-lg font-semibold text-celestial">{{ $meaning->name }}</h3>
                            @if ($meaning->tagline)
                                <p class="mt-1 text-[11px] text-ink-muted line-clamp-2">{{ $meaning->tagline }}</p>
                            @endif
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Tabbed Product Showcase: Bestsellers, New Arrivals, Trending --}}
    @if ($bestsellers->isNotEmpty())
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16" x-data="{ activeTab: 'bestsellers' }">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10">
                <div>
                    <span class="text-xs font-semibold uppercase tracking-[0.2em] text-champagne-dark">Curated Pieces</span>
                    <h2 class="mt-2 font-serif text-3xl sm:text-4xl font-semibold text-celestial">Signature Collection</h2>
                </div>

                <div class="inline-flex rounded-full border border-ivory-deep bg-white p-1 shadow-sm self-start">
                    <button
                        type="button"
                        @click="activeTab = 'bestsellers'"
                        :class="activeTab === 'bestsellers' ? 'bg-celestial text-white' : 'text-ink-muted hover:text-celestial'"
                        class="rounded-full px-4 py-2 text-xs font-semibold transition"
                    >
                        Best Sellers
                    </button>
                    <button
                        type="button"
                        @click="activeTab = 'new'"
                        :class="activeTab === 'new' ? 'bg-celestial text-white' : 'text-ink-muted hover:text-celestial'"
                        class="rounded-full px-4 py-2 text-xs font-semibold transition"
                    >
                        New Arrivals
                    </button>
                    <button
                        type="button"
                        @click="activeTab = 'trending'"
                        :class="activeTab === 'trending' ? 'bg-celestial text-white' : 'text-ink-muted hover:text-celestial'"
                        class="rounded-full px-4 py-2 text-xs font-semibold transition"
                    >
                        Trending
                    </button>
                </div>
            </div>

            <div x-show="activeTab === 'bestsellers'" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ($bestsellers as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>

            <div x-show="activeTab === 'new'" x-cloak class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ($newArrivals as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>

            <div x-show="activeTab === 'trending'" x-cloak class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ($trendingProducts as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>

            <div class="mt-10 text-center">
                <a href="{{ route('shop') }}" class="btn-secondary">Browse Full Catalog</a>
            </div>
        </section>
    @endif

    {{-- Featured Crystal Guide --}}
    @if ($crystals->isNotEmpty())
        <section class="bg-sage/35 border-y border-sage-muted/50 py-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
                    <div>
                        <span class="text-xs font-semibold uppercase tracking-[0.2em] text-champagne-dark">Mineral Wisdom</span>
                        <h2 class="mt-2 font-serif text-3xl sm:text-4xl font-semibold text-celestial">Featured Crystal Collection</h2>
                    </div>
                    <a href="{{ route('crystals.index') }}" class="text-sm font-medium text-celestial hover:text-champagne-dark transition">
                        Explore All Crystals &rarr;
                    </a>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach ($crystals as $crystal)
                        <a href="{{ route('crystals.show', $crystal->slug) }}" class="card-luxury p-6 flex flex-col justify-between group">
                            <div>
                                <div class="flex items-center justify-between gap-2">
                                    <x-badge variant="gold">{{ $crystal->chakra ?? 'Natural Mineral' }}</x-badge>
                                    <span class="text-[11px] text-ink-subtle">{{ $crystal->origin }}</span>
                                </div>
                                <h3 class="mt-4 font-serif text-2xl font-semibold text-celestial group-hover:text-champagne-dark transition">{{ $crystal->name }}</h3>
                                <p class="mt-2 text-sm text-ink-muted line-clamp-3">{{ $crystal->short_description }}</p>
                            </div>
                            <span class="mt-5 inline-flex items-center gap-1 text-xs font-semibold text-celestial">
                                Discover {{ $crystal->name }} &rarr;
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Gifting Collections & Corporate CTA --}}
    @if ($giftingCategories->isNotEmpty())
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="rounded-3xl border border-ivory-deep bg-white p-8 sm:p-12 shadow-luxury">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                    <div class="lg:col-span-5">
                        <span class="text-xs font-semibold uppercase tracking-[0.2em] text-champagne-dark">Meaningful Presents</span>
                        <h2 class="mt-2 font-serif text-3xl sm:text-4xl font-semibold text-celestial">Thoughtful Spiritual Gifting</h2>
                        <p class="mt-4 text-sm sm:text-base leading-relaxed text-ink-muted">
                            From milestone birthdays and anniversaries to bespoke corporate hampers, share beauty paired with positive intention.
                        </p>
                        <div class="mt-6 flex flex-wrap gap-3">
                            <a href="{{ route('gifting.index') }}" class="btn-primary">Explore Gift Hampers</a>
                            <a href="{{ route('gifting.index') }}#bulk-enquiry" class="btn-secondary">Corporate Bulk Enquiry</a>
                        </div>
                    </div>
                    <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach ($giftingCategories as $gift)
                            <a href="{{ route('gifting.show', $gift->slug) }}" class="rounded-2xl border border-ivory-deep bg-ivory/70 p-5 hover:border-champagne hover:bg-ivory-soft transition">
                                <span class="text-[11px] font-semibold uppercase tracking-widest text-champagne-dark">{{ $gift->occasion ?? 'Gifting' }}</span>
                                <h3 class="mt-1 font-serif text-xl font-semibold text-celestial">{{ $gift->name }}</h3>
                                <p class="mt-1.5 text-xs text-ink-muted line-clamp-2">{{ $gift->description }}</p>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- Why Choose Divine Astrology --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="card-luxury p-6">
                <i data-lucide="gem" class="w-6 h-6 text-champagne-dark"></i>
                <h3 class="mt-4 font-serif text-xl font-semibold text-celestial">Ethically Sourced</h3>
                <p class="mt-2 text-sm text-ink-muted">Hand-selected natural stones and Rudraksha with honest origin notes.</p>
            </div>
            <div class="card-luxury p-6">
                <i data-lucide="sparkles" class="w-6 h-6 text-champagne-dark"></i>
                <h3 class="mt-4 font-serif text-xl font-semibold text-celestial">Mindfully Cleansed</h3>
                <p class="mt-2 text-sm text-ink-muted">Prepared respectfully and packed in protective keepsake boxes.</p>
            </div>
            <div class="card-luxury p-6">
                <i data-lucide="shield-check" class="w-6 h-6 text-champagne-dark"></i>
                <h3 class="mt-4 font-serif text-xl font-semibold text-celestial">Flexible Checkout</h3>
                <p class="mt-2 text-sm text-ink-muted">Order effortlessly as a guest or registered member with live tracking.</p>
            </div>
            <div class="card-luxury p-6">
                <i data-lucide="gift" class="w-6 h-6 text-champagne-dark"></i>
                <h3 class="mt-4 font-serif text-xl font-semibold text-celestial">Bespoke Gifting</h3>
                <p class="mt-2 text-sm text-ink-muted">Curated hampers for personal celebrations and corporate teams.</p>
            </div>
        </div>
    </section>

    {{-- Customer Testimonials --}}
    @if ($testimonials->isNotEmpty())
        <section class="bg-ivory-soft border-y border-ivory-deep/80 py-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-2xl mx-auto mb-10">
                    <span class="text-xs font-semibold uppercase tracking-[0.2em] text-champagne-dark">Community Reflections</span>
                    <h2 class="mt-2 font-serif text-3xl sm:text-4xl font-semibold text-celestial">Loved by Mindful Buyers</h2>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach ($testimonials as $rev)
                        <div class="card-luxury p-6 flex flex-col justify-between">
                            <div>
                                <p class="text-xs font-semibold text-champagne-dark">{{ $rev->rating }} / 5 ★</p>
                                <p class="mt-3 text-sm text-ink leading-relaxed">“{{ $rev->comment }}”</p>
                            </div>
                            <div class="mt-5 pt-4 border-t border-ivory-deep text-xs text-ink-muted">
                                <strong class="text-celestial">{{ $rev->reviewer_name }}</strong>
                                @if ($rev->product) &bull; {{ $rev->product->name }} @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Divine Journal / Blog --}}
    @if ($blogs->isNotEmpty())
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
                <div>
                    <span class="text-xs font-semibold uppercase tracking-[0.2em] text-champagne-dark">Crystal Wisdom</span>
                    <h2 class="mt-2 font-serif text-3xl sm:text-4xl font-semibold text-celestial">From the Divine Journal</h2>
                </div>
                <a href="{{ route('blog.index') }}" class="text-sm font-medium text-celestial hover:text-champagne-dark transition">
                    Read All Articles &rarr;
                </a>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach ($blogs as $blog)
                    <a href="{{ route('blog.show', $blog->slug) }}" class="card-luxury p-6 flex flex-col justify-between group">
                        <div>
                            <span class="text-[11px] font-semibold uppercase tracking-widest text-champagne-dark">{{ $blog->category ?: 'Journal' }} &bull; {{ $blog->read_time_minutes }} min read</span>
                            <h3 class="mt-2 font-serif text-2xl font-semibold text-celestial group-hover:text-champagne-dark transition">{{ $blog->title }}</h3>
                            @if ($blog->excerpt)
                                <p class="mt-2 text-sm text-ink-muted line-clamp-3">{{ $blog->excerpt }}</p>
                            @endif
                        </div>
                        <span class="mt-5 text-xs font-semibold text-celestial">Read More &rarr;</span>
                    </a>
                @endforeach
            </div>
        </section>
    @endif
@endsection
