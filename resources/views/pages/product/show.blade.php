@extends('layouts.app')

@section('title', ($product->seo_title ?: $product->name) . ' — Crystal ऊर्जा')
@section('meta_description', $product->seo_description ?: ($product->short_description ?: "Buy authentic {$product->name} at Crystal ऊर्जा. Ethically sourced natural crystal cleansed before dispatch."))
@section('meta_keywords', implode(', ', array_filter([
    $product->name,
    $product->category?->name,
    $product->material,
    $product->color ? $product->color . ' Crystal' : null,
    $product->crystals->pluck('name')->implode(', '),
    $product->meanings->pluck('name')->implode(', '),
    'Crystal ऊर्जा crystals India',
])))
@section('og_type', 'product')
@section('og_image', $product->images->first()?->url ?: asset('images/newlogo.png'))

@push('meta')
    @php
        $jsonFlags = JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE;
        $productLd = array_filter([
            '@context' => 'https://schema.org/',
            '@type' => 'Product',
            'name' => $product->name,
            'sku' => $product->sku,
            'image' => $product->images->pluck('url')->values()->all(),
            'description' => $product->short_description ?: $product->name,
            'category' => $product->category?->name,
            'material' => $product->material,
            'color' => $product->color,
            'brand' => ['@type' => 'Brand', 'name' => 'Crystal ऊर्जा'],
            'aggregateRating' => $product->reviews_count > 0 ? [
                '@type' => 'AggregateRating',
                'ratingValue' => (string) ($product->rating_average ?: 4.9),
                'reviewCount' => (int) $product->reviews_count,
            ] : null,
            'offers' => [
                '@type' => 'Offer',
                'priceCurrency' => config('divine.currency', 'INR'),
                'price' => (string) $product->price,
                'priceValidUntil' => now()->addYear()->toDateString(),
                'itemCondition' => 'https://schema.org/NewCondition',
                'availability' => $product->stock_quantity > 0 ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
                'url' => route('product.show', $product->slug),
                'seller' => ['@type' => 'Organization', 'name' => 'Crystal ऊर्जा'],
                'shippingDetails' => [
                    '@type' => 'OfferShippingDetails',
                    'shippingDestination' => ['@type' => 'DefinedRegion', 'addressCountry' => 'IN'],
                    'shippingRate' => [
                        '@type' => 'MonetaryAmount',
                        'value' => (float) $product->price >= 999 ? '0' : '70',
                        'currency' => config('divine.currency', 'INR'),
                    ],
                ],
                'hasMerchantReturnPolicy' => [
                    '@type' => 'MerchantReturnPolicy',
                    'applicableCountry' => 'IN',
                    'returnPolicyCategory' => 'https://schema.org/MerchantReturnFiniteReturnWindow',
                    'merchantReturnDays' => 2,
                    'returnMethod' => 'https://schema.org/ReturnByMail',
                ],
            ],
        ]);
        $breadcrumbLd = [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => array_values(array_filter([
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Shop', 'item' => route('shop')],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $product->name, 'item' => route('product.show', $product->slug)],
            ])),
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($productLd, $jsonFlags) !!}</script>
    <script type="application/ld+json">{!! json_encode($breadcrumbLd, $jsonFlags) !!}</script>
@endpush

@section('content')
    @php
        $symbol = config('divine.currency_symbol', '₹');
        $variantsPayload = $product->variants->map(fn ($v) => [
            'id' => $v->id,
            'name' => $v->name,
            'sku' => $v->sku,
            'price' => (float) $v->price,
            'compare_at_price' => $v->compare_at_price ? (float) $v->compare_at_price : null,
            'stock' => (int) $v->stock_quantity,
        ])->values();

        $imagesPayload = $product->images->map(fn ($img) => [
            'url' => $img->url,
            'alt' => $img->alt_text ?: $product->name,
        ])->values();
    @endphp

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10" x-data="productPage({
        baseSku: @js($product->sku),
        basePrice: {{ (float) $product->price }},
        baseCompare: {{ $product->compare_at_price ? (float) $product->compare_at_price : 'null' }},
        baseStock: {{ (int) $product->stock_quantity }},
        variants: @js($variantsPayload),
        images: @js($imagesPayload),
    })">
        <x-breadcrumb :items="array_filter([
            ['label' => 'Shop', 'url' => route('shop')],
            $product->category ? ['label' => $product->category->name, 'url' => route('categories.show', $product->category->slug)] : null,
            ['label' => $product->name],
        ])" />

        <div class="mt-8 grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
            {{-- Image Gallery --}}
            <div class="lg:col-span-6 space-y-4">
                <div class="aspect-square rounded-3xl border border-ivory-deep bg-gradient-to-br from-ivory-soft via-ivory to-sage/40 overflow-hidden flex items-center justify-center shadow-card">
                    <template x-if="activeImage">
                        <img :src="activeImage" width="600" height="600" alt="{{ $product->name }}" class="h-full w-full object-cover">
                    </template>
                    <template x-if="!activeImage">
                        <div class="text-center p-10 text-champagne-dark">
                            <div class="mx-auto h-24 w-24 rounded-full bg-white/90 border border-champagne/40 flex items-center justify-center shadow-sm">
                                <i data-lucide="sparkles" class="w-10 h-10"></i>
                            </div>
                            <p class="mt-4 text-xs uppercase tracking-[0.2em] text-ink-subtle">{{ $product->category?->name ?? 'Crystal ऊर्जा' }}</p>
                        </div>
                    </template>
                </div>

                @if ($product->images->count() > 1)
                    <div class="grid grid-cols-5 gap-3">
                        <template x-for="(img, idx) in images" :key="idx">
                            <button
                                type="button"
                                @click="activeImage = img.url"
                                :class="activeImage === img.url ? 'border-celestial ring-2 ring-champagne/50' : 'border-ivory-deep'"
                                class="aspect-square rounded-xl border overflow-hidden bg-ivory-soft"
                            >
                                <img :src="img.url" :alt="img.alt" width="120" height="120" class="h-full w-full object-cover">
                            </button>
                        </template>
                    </div>
                @endif
            </div>

            {{-- Product Summary & Variant Selector --}}
            <div class="lg:col-span-6">
                @if ($product->category)
                    <a href="{{ route('categories.show', $product->category->slug) }}" class="text-xs font-semibold uppercase tracking-[0.2em] text-champagne-dark hover:text-celestial">
                        {{ $product->category->name }}
                    </a>
                @endif

                <h1 class="mt-2 font-serif text-3xl sm:text-4xl font-semibold text-celestial">{{ $product->name }}</h1>

                <div class="mt-3 flex flex-wrap items-center gap-4 text-xs text-ink-muted">
                    <span>SKU: <strong class="text-ink" x-text="currentSku"></strong></span>
                    @if ($product->rating_average > 0)
                        <span class="inline-flex items-center gap-1 text-champagne-dark font-semibold">
                            <i data-lucide="star" class="w-3.5 h-3.5 fill-champagne stroke-champagne"></i>
                            {{ number_format((float) $product->rating_average, 1) }} ({{ $product->reviews_count }} reviews)
                        </span>
                    @endif
                    <span x-show="currentStock > 0" class="inline-flex items-center gap-1 text-celestial font-semibold">
                        In Stock (<span x-text="currentStock"></span>)
                    </span>
                    <span x-show="currentStock <= 0" x-cloak class="text-red-600 font-semibold">Out of Stock</span>
                </div>

                <div class="mt-6 flex items-baseline gap-3">
                    <span class="font-serif text-3xl font-semibold text-celestial">
                        {{ $symbol }}<span x-text="Number(currentPrice).toLocaleString('en-IN')"></span>
                    </span>
                    <template x-if="currentCompare && currentCompare > currentPrice">
                        <span class="text-base text-ink-subtle line-through">
                            {{ $symbol }}<span x-text="Number(currentCompare).toLocaleString('en-IN')"></span>
                        </span>
                    </template>
                </div>

                @if ($product->short_description)
                    <p class="mt-4 text-sm sm:text-base text-ink-muted leading-relaxed">{{ $product->short_description }}</p>
                @endif

                {{-- Variant Selector --}}
                @if ($product->variants->isNotEmpty())
                    <div class="mt-6">
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-2.5">Select Option / Size</label>
                        <div class="flex flex-wrap gap-2.5">
                            <template x-for="variant in variants" :key="variant.id">
                                <button
                                    type="button"
                                    @click="selectVariant(variant)"
                                    :class="selectedVariantId === variant.id ? 'border-celestial bg-celestial text-white shadow-sm' : 'border-ivory-deep bg-white text-celestial hover:border-champagne'"
                                    class="rounded-xl border px-4 py-2.5 text-xs font-semibold transition"
                                >
                                    <span x-text="variant.name"></span>
                                </button>
                            </template>
                        </div>
                    </div>
                @endif

                {{-- Quantity & Action Buttons --}}
                <form method="POST" action="{{ route('cart.add') }}" class="mt-7 flex flex-wrap items-center gap-3">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <input type="hidden" name="product_variant_id" :value="selectedVariantId || ''">
                    <input type="hidden" name="quantity" :value="qty">

                    <div class="inline-flex items-center rounded-full border border-ivory-deep bg-white px-2 py-1">
                        <button type="button" @click="qty = Math.max(1, qty - 1)" class="h-8 w-8 rounded-full hover:bg-ivory-soft text-celestial font-semibold">-</button>
                        <span class="w-10 text-center text-sm font-semibold" x-text="qty"></span>
                        <button type="button" @click="qty = Math.min(Math.max(1, currentStock), qty + 1)" class="h-8 w-8 rounded-full hover:bg-ivory-soft text-celestial font-semibold">+</button>
                    </div>

                    <button
                        type="button"
                        @click="$store.cartDrawer.add({{ $product->id }}, selectedVariantId, qty)"
                        :disabled="currentStock <= 0"
                        class="btn-primary flex-1 justify-center"
                    >
                        <i data-lucide="shopping-bag" class="w-4 h-4"></i>
                        Add to Sacred Bag
                    </button>

                    <button
                        type="submit"
                        name="buy_now"
                        value="1"
                        :disabled="currentStock <= 0"
                        class="btn-gold justify-center"
                    >
                        Buy Now
                    </button>
                </form>

                @auth
                    <form method="POST" action="{{ route('wishlist.toggle') }}" class="mt-3">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <button type="submit" class="inline-flex items-center gap-1.5 text-xs font-medium text-ink-muted hover:text-celestial transition">
                            <i data-lucide="heart" class="w-4 h-4"></i>
                            Save to Wishlist
                        </button>
                    </form>
                @endauth

                {{-- Meanings & Crystals Linked --}}
                @if ($product->meanings->isNotEmpty() || $product->crystals->isNotEmpty())
                    <div class="mt-8 pt-6 border-t border-ivory-deep space-y-3">
                        @if ($product->meanings->isNotEmpty())
                            <div class="flex flex-wrap items-center gap-2 text-xs">
                                <span class="text-ink-muted font-medium">Intentions:</span>
                                @foreach ($product->meanings as $m)
                                    <a href="{{ route('meanings.show', $m->slug) }}" class="rounded-full bg-sage/60 px-3 py-1 font-medium text-celestial hover:bg-sage transition">
                                        {{ $m->name }}
                                    </a>
                                @endforeach
                            </div>
                        @endif
                        @if ($product->crystals->isNotEmpty())
                            <div class="flex flex-wrap items-center gap-2 text-xs">
                                <span class="text-ink-muted font-medium">Crystals:</span>
                                @foreach ($product->crystals as $c)
                                    <a href="{{ route('crystals.show', $c->slug) }}" class="rounded-full bg-champagne/15 px-3 py-1 font-medium text-champagne-dark hover:bg-champagne/25 transition">
                                        {{ $c->name }}
                                    </a>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endif

                {{-- Details Tabs --}}
                <div class="mt-8 pt-6 border-t border-ivory-deep" x-data="{ tab: 'description' }">
                    <div class="flex gap-6 border-b border-ivory-deep text-xs font-semibold uppercase tracking-wider">
                        <button type="button" @click="tab = 'description'" :class="tab === 'description' ? 'border-b-2 border-celestial text-celestial pb-3' : 'text-ink-muted pb-3'">Description</button>
                        <button type="button" @click="tab = 'specs'" :class="tab === 'specs' ? 'border-b-2 border-celestial text-celestial pb-3' : 'text-ink-muted pb-3'">Specifications</button>
                        <button type="button" @click="tab = 'shipping'" :class="tab === 'shipping' ? 'border-b-2 border-celestial text-celestial pb-3' : 'text-ink-muted pb-3'">Shipping</button>
                    </div>

                    <div class="pt-4 text-sm text-ink-muted leading-relaxed">
                        <div x-show="tab === 'description'">
                            {!! nl2br(e($product->description ?: $product->short_description)) !!}
                        </div>
                        <div x-show="tab === 'specs'" x-cloak class="space-y-2">
                            @if ($product->material)
                                <p><strong class="text-ink">Material:</strong> {{ $product->material }}</p>
                            @endif
                            @if ($product->color)
                                <p><strong class="text-ink">Color:</strong> {{ $product->color }}</p>
                            @endif
                            @if ($product->weight)
                                <p><strong class="text-ink">Weight:</strong> {{ $product->weight }}</p>
                            @endif
                        </div>
                        <div x-show="tab === 'shipping'" x-cloak>
                            <p>Dispatched within 24–48 business hours. Complimentary standard shipping on orders above ₹1,499 across India.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Customer Reviews & Write a Review --}}
        <section class="mt-16 pt-12 border-t border-ivory-deep grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
            <div class="lg:col-span-7 space-y-4">
                <h2 class="font-serif text-3xl font-semibold text-celestial">Customer Reviews</h2>
                @forelse ($product->approvedReviews as $review)
                    <div class="card-luxury p-5 space-y-2">
                        <div class="flex items-center justify-between gap-2">
                            <div>
                                <span class="font-semibold text-sm text-celestial">{{ $review->reviewer_name }}</span>
                                @if ($review->is_verified_purchase)
                                    <x-badge variant="sage" class="ml-1">Verified Buyer</x-badge>
                                @endif
                            </div>
                            <span class="text-xs font-semibold text-champagne-dark">{{ $review->rating }} / 5 ★</span>
                        </div>
                        @if ($review->title)
                            <p class="font-medium text-sm text-celestial">{{ $review->title }}</p>
                        @endif
                        <p class="text-sm text-ink-muted">{{ $review->comment }}</p>
                    </div>
                @empty
                    <p class="text-sm text-ink-muted">No reviews yet. Be the first to share your experience!</p>
                @endforelse
            </div>

            <div class="lg:col-span-5 card-luxury p-6">
                <h3 class="font-serif text-2xl font-semibold text-celestial mb-4">Write a Review</h3>
                <form method="POST" action="{{ route('product.reviews.store', $product) }}" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Your Name *</label>
                        <input type="text" name="reviewer_name" value="{{ old('reviewer_name', auth()->user()?->name) }}" required class="input-luxury">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Rating *</label>
                        <select name="rating" class="input-luxury">
                            <option value="5">5 Stars — Exceptional</option>
                            <option value="4">4 Stars — Very Good</option>
                            <option value="3">3 Stars — Good</option>
                            <option value="2">2 Stars — Fair</option>
                            <option value="1">1 Star — Poor</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Review Title</label>
                        <input type="text" name="title" value="{{ old('title') }}" class="input-luxury">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Your Review *</label>
                        <textarea name="comment" rows="3" required class="input-luxury">{{ old('comment') }}</textarea>
                    </div>
                    <button type="submit" class="btn-primary w-full justify-center">Submit Review</button>
                </form>
            </div>
        </section>

        {{-- Related Products --}}
        @if ($relatedProducts->isNotEmpty())
            <section class="mt-20 pt-12 border-t border-ivory-deep">
                <h2 class="font-serif text-3xl font-semibold text-celestial mb-8">You May Also Love</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach ($relatedProducts as $rel)
                        <x-product-card :product="$rel" />
                    @endforeach
                </div>
            </section>
        @endif

        {{-- Recently Viewed --}}
        @if ($recentlyViewed->isNotEmpty())
            <section class="mt-16 pt-12 border-t border-ivory-deep">
                <h2 class="font-serif text-2xl font-semibold text-celestial mb-6">Recently Viewed</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach ($recentlyViewed as $recent)
                        <x-product-card :product="$recent" />
                    @endforeach
                </div>
            </section>
        @endif
    </div>

    <script>
        function productPage(config) {
            const firstVariant = config.variants.length > 0 ? config.variants[0] : null;
            return {
                images: config.images,
                activeImage: config.images.length > 0 ? config.images[0].url : null,
                variants: config.variants,
                selectedVariantId: firstVariant ? firstVariant.id : null,
                currentSku: firstVariant ? firstVariant.sku : config.baseSku,
                currentPrice: firstVariant ? firstVariant.price : config.basePrice,
                currentCompare: firstVariant ? firstVariant.compare_at_price : config.baseCompare,
                currentStock: firstVariant ? firstVariant.stock : config.baseStock,
                qty: 1,
                selectVariant(variant) {
                    this.selectedVariantId = variant.id;
                    this.currentSku = variant.sku;
                    this.currentPrice = variant.price;
                    this.currentCompare = variant.compare_at_price;
                    this.currentStock = variant.stock;
                    this.qty = 1;
                },
            };
        }
    </script>
@endsection
