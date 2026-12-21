@extends('layouts.app')

@section('title', 'Crystal ऊर्जा — Healing Crystals, Rudraksha & Astrology')
@section('meta_description', 'Shop ethically sourced healing crystals, crystal bracelets, Rudraksha & gifting or book Lal Kitab consultations at Crystal ऊर्जा.')
@section('meta_keywords', 'Crystal ऊर्जा, healing crystals India, crystal bracelets, Pyrite bracelet, Rose Quartz, Amethyst geode, Rudraksha mala, Lal Kitab astrology, crystal wellness consultation, Ankita, Vippul Vasudeva')

@push('meta')
    @php
        $jsonFlags = JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE;
        $orgLd = [
            '@context' => 'https://schema.org',
            '@type' => 'Store',
            '@id' => route('home') . '#organization',
            'name' => 'Crystal ऊर्जा',
            'alternateName' => 'Crystal ऊर्जा — Shop Positive • Wear Positive',
            'description' => 'Ethically sourced earth-mined healing crystals, authentic Rudraksha beads, intentional gifting, and Lal Kitab / crystal consultations in India.',
            'url' => route('home'),
            'logo' => asset('images/newlogo.png'),
            'email' => rescue(fn () => \App\Models\Setting::getValue('support_email', 'care@divineastrology.com'), 'care@divineastrology.com', false),
            'telephone' => '+91-95753-70343',
            'priceRange' => '₹₹',
            'founder' => [
                ['@type' => 'Person', 'name' => 'Ankita Garg', 'jobTitle' => 'Co-Founder & CEO, Certified Crystal Healer & Lal Kitab Astrologer'],
                ['@type' => 'Person', 'name' => 'Vippul Vasudeva', 'jobTitle' => 'Founder & Crystal Wellness Specialist'],
            ],
            'openingHoursSpecification' => [
                '@type' => 'OpeningHoursSpecification',
                'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'],
                'opens' => '10:00',
                'closes' => '18:00',
            ],
            'address' => ['@type' => 'PostalAddress', 'addressLocality' => 'Jaipur & Mumbai', 'addressCountry' => 'IN'],
        ];
        $siteLd = [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            '@id' => route('home') . '#website',
            'name' => 'Crystal ऊर्जा',
            'url' => route('home'),
            'publisher' => ['@id' => route('home') . '#organization'],
            'potentialAction' => [
                '@type' => 'SearchAction',
                'target' => route('shop') . '?q={search_term_string}',
                'query-input' => 'required name=search_term_string',
            ],
        ];
        $homeFaqLd = [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => [
                [
                    '@type' => 'Question',
                    'name' => 'Are Crystal ऊर्जा crystals natural and authentic?',
                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Yes. Every stone and Rudraksha bead is ethically sourced, quality-checked, and left natural without synthetic enhancement.'],
                ],
                [
                    '@type' => 'Question',
                    'name' => 'Can I place an order without creating an account?',
                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Yes. Both guest checkout and registered customer accounts are supported, and every guest receives a secure order tracking link.'],
                ],
                [
                    '@type' => 'Question',
                    'name' => 'How are crystals prepared before shipping?',
                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Each piece is carefully inspected, gently cleansed, and packed in protective keepsake packaging prior to dispatch.'],
                ],
                [
                    '@type' => 'Question',
                    'name' => 'Do you offer bulk or corporate spiritual gifting?',
                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Yes, we curate custom hampers for festivals, weddings, and corporate teams through our dedicated Gifting enquiry page.'],
                ],
            ],
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($orgLd, $jsonFlags) !!}</script>
    <script type="application/ld+json">{!! json_encode($siteLd, $jsonFlags) !!}</script>
    <script type="application/ld+json">{!! json_encode($homeFaqLd, $jsonFlags) !!}</script>
@endpush

@section('content')
    @php
        $heroSlides = $banners->isNotEmpty() ? $banners->values() : collect([
            (object) [
                'badge_text' => 'Listen to What Lies Within',
                'title' => 'Guidance Beyond the Ordinary',
                'subtitle' => 'Experience authentic spiritual wisdom, ethically sourced crystals, and thoughtful rituals for calm and clarity.',
                'button_text' => 'Explore Collection',
                'button_url' => route('shop'),
                'image_path' => null,
            ],
        ]);
    @endphp

    {{-- 1. Full-Width Dynamic Admin Banner Auto-Slider (Just Below Header) --}}
    <section
        class="hero-banner"
        x-data="heroBannerSlider({{ $heroSlides->count() }})"
        @mouseenter="pause()"
        @mouseleave="resume()"
    >
        <div class="hero-sparkles" aria-hidden="true"></div>
        <div class="hero-aura-ring" aria-hidden="true"></div>

        @foreach ($heroSlides as $idx => $slide)
            @php
                $rawPath = (string) ($slide->image_path ?? '');
                $isPublicBanner = str_starts_with($rawPath, 'images/');
                $isCustomBanner = $rawPath !== '' && ! $isPublicBanner;
                $slideBg = $rawPath === ''
                    ? asset('images/banners/hero-1.jpg')
                    : ($isPublicBanner ? asset($rawPath) : asset('storage/' . $rawPath));
                $thumbBg = $isPublicBanner && str_starts_with($rawPath, 'images/banners/')
                    ? asset(str_replace('images/banners/', 'images/thumbs/banners/', $rawPath))
                    : ($rawPath === '' ? asset('images/thumbs/banners/hero-1.jpg') : null);
            @endphp
            <div
                x-show="active === {{ $idx }}"
                x-transition:enter="transition ease-out duration-500"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                class="relative w-full"
                @if ($idx > 0) x-cloak @endif
            >
                <img
                    src="{{ $slideBg }}"
                    @if ($thumbBg)
                        srcset="{{ $thumbBg }} 768w, {{ $slideBg }} 1376w"
                        sizes="100vw"
                    @endif
                    width="1376"
                    height="768"
                    @if ($idx > 0) loading="lazy" @else fetchpriority="high" @endif
                    alt="{{ $slide->title }}"
                    class="hero-slide-img absolute inset-0 h-full w-full object-cover object-right"
                >
                <div class="hero-banner-overlay"></div>

                <div class="hero-banner-inner max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="max-w-xl w-full hero-stagger">
                        @if (!empty($slide->badge_text))
                            <span class="hero-badge-pill">
                                <i data-lucide="sparkles" class="w-3.5 h-3.5"></i>
                                {{ $slide->badge_text }}
                            </span>
                        @endif

                        @if ($idx === 0)
                            <h1 class="mt-4 text-5xl sm:text-6xl lg:text-[64px] font-medium hero-banner-title">
                                @if (trim($slide->title) === 'Guidance Beyond the Ordinary')
                                    Guidance Beyond<br>
                                    <span class="hero-banner-title-accent">the Ordinary</span>
                                @else
                                    {{ $slide->title }}
                                @endif
                            </h1>
                        @else
                            <h2 class="mt-4 text-5xl sm:text-6xl lg:text-[64px] font-medium hero-banner-title">
                                @if (trim($slide->title) === 'Guidance Beyond the Ordinary')
                                    Guidance Beyond<br>
                                    <span class="hero-banner-title-accent">the Ordinary</span>
                                @else
                                    {{ $slide->title }}
                                @endif
                            </h2>
                        @endif

                        @if (!empty($slide->subtitle))
                            <p class="mt-5 text-sm sm:text-base leading-relaxed max-w-md hero-banner-subtitle">
                                {{ $slide->subtitle }}
                            </p>
                        @endif

                        <div class="mt-7 flex flex-col sm:flex-row sm:flex-wrap sm:items-center gap-3.5 sm:gap-4">
                            <a href="{{ $slide->button_url ?: route('shop') }}" class="hero-btn-highlight btn-shimmer w-full sm:w-auto">
                                <span>{{ $slide->button_text ?: 'Explore Collection' }}</span>
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                            <a href="{{ route('booking.create') }}" class="hero-banner-outline-btn btn-shimmer w-full sm:w-auto">
                                <i data-lucide="calendar" class="w-4 h-4"></i>
                                <span>Book a Consultation</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach

        @if ($heroSlides->count() > 1)
            <button type="button" @click="prev()" class="hero-arrow-btn left-4 hidden sm:flex" aria-label="Previous banner">
                <i data-lucide="chevron-left" class="w-5 h-5"></i>
            </button>
            <button type="button" @click="next()" class="hero-arrow-btn right-4 hidden sm:flex" aria-label="Next banner">
                <i data-lucide="chevron-right" class="w-5 h-5"></i>
            </button>
        @endif

        {{-- Active Banner Dots --}}
        <div class="hero-dots" aria-label="Banner slide indicators">
            @foreach ($heroSlides as $idx => $slide)
                <button
                    type="button"
                    @click="goTo({{ $idx }})"
                    :class="active === {{ $idx }} ? 'hero-dot hero-dot-active' : 'hero-dot'"
                    aria-label="Go to slide {{ $idx + 1 }}"
                ></button>
            @endforeach
        </div>
    </section>

    {{-- 2. Introduction Section --}}
    <section class="bg-cream-band section-band-compact px-4">
        <div class="max-w-3xl mx-auto text-center reveal">
            <p class="font-serif italic text-lg text-[#7A6B7F]">Welcome to</p>
            <h2 class="mt-1 font-serif text-4xl sm:text-5xl font-medium text-ink">Crystal ऊर्जा</h2>
            <p class="mt-5 text-sm sm:text-base leading-relaxed text-ink-muted max-w-2xl mx-auto">
                A sanctuary for self-discovery, mindful energy alignment, and sacred connection. Discover the wisdom of natural crystals, authentic Rudraksha, and intention-led rituals — curated with care, just for you.
            </p>
            <div class="mt-8 flex items-center justify-center gap-4 max-w-xs mx-auto">
                <span class="h-px flex-1 bg-[#C8A46B]/40"></span>
                <i data-lucide="sparkles" class="w-4 h-4 text-[#C8A46B]"></i>
                <span class="h-px flex-1 bg-[#C8A46B]/40"></span>
            </div>
        </div>
    </section>

    {{-- 3. Sacred Guidance & Discovery Paths (5 Cards — No Product Prices on Home) --}}
    <section class="bg-lavender-band py-16 sm:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <span class="eyebrow-label justify-center">
                    <i data-lucide="sparkles" class="w-3.5 h-3.5"></i>
                    Paths to Clarity &amp; Harmony
                </span>
                <h2 class="mt-2 font-serif text-3xl sm:text-4xl font-medium text-ink">Find the guidance that calls to you</h2>
                <p class="mt-2 text-sm text-ink-muted">Five thoughtful ways to explore crystals, intentions, and sacred gifts.</p>
            </div>

            @php
                $paths = [
                    ['title' => 'Crystal Wisdom', 'desc' => 'Explore raw stones, amethyst clusters, rose quartz, and pyrite profiles.', 'url' => route('crystals.index'), 'icon' => 'hexagon', 'thumb' => asset('images/thumbs/hero-crystals-480.jpg'), 'img' => asset('images/hero-crystals.jpg'), 'w' => 480, 'h' => 268],
                    ['title' => 'Shop by Meaning', 'desc' => 'Choose intentions centered on calm, confidence, love, wealth, or protection.', 'url' => route('meanings.index'), 'icon' => 'sparkles', 'thumb' => asset('images/thumbs/sanctuary-ritual-480.jpg'), 'img' => asset('images/sanctuary-ritual.jpg'), 'w' => 480, 'h' => 358],
                    ['title' => 'Sacred Forms', 'desc' => 'Discover hand-strung bracelets, authentic Rudraksha, pendants, and altar art.', 'url' => route('categories.index'), 'icon' => 'gem', 'thumb' => asset('images/thumbs/hero-crystals-480.jpg'), 'img' => asset('images/hero-crystals.jpg'), 'w' => 480, 'h' => 268],
                    ['title' => 'Mindful Gifting', 'desc' => 'Curated keepsakes and bespoke hampers for celebrations and corporate teams.', 'url' => route('gifting.index'), 'icon' => 'gift', 'thumb' => asset('images/thumbs/sanctuary-ritual-480.jpg'), 'img' => asset('images/sanctuary-ritual.jpg'), 'w' => 480, 'h' => 358],
                    ['title' => 'Full Sanctuary Shop', 'desc' => 'Filter our entire ethically sourced catalog by crystal, color, or intention.', 'url' => route('shop'), 'icon' => 'shopping-bag', 'thumb' => asset('images/thumbs/sanctuary-ritual-480.jpg'), 'img' => asset('images/sanctuary-ritual.jpg'), 'w' => 480, 'h' => 358],
                ];
            @endphp

            <div class="mobile-snap-row cols-5" data-reveal-stagger>
                @foreach ($paths as $path)
                    <a href="{{ $path['url'] }}" class="mobile-snap-card da-card-hover reveal group bg-cream-band border border-[#E6DCEB] flex flex-col justify-between overflow-hidden transition">
                        <div>
                            <div class="relative aspect-[4/3] overflow-hidden bg-[#2C1633]">
                                <img
                                    src="{{ $path['thumb'] }}"
                                    srcset="{{ $path['thumb'] }} 480w, {{ $path['img'] }} 1200w"
                                    sizes="(max-width: 640px) 80vw, (max-width: 1024px) 42vw, 240px"
                                    width="{{ $path['w'] }}"
                                    height="{{ $path['h'] }}"
                                    loading="lazy"
                                    alt="{{ $path['title'] }}"
                                    class="h-full w-full object-cover da-card-img"
                                >
                                <span class="absolute bottom-3 left-3 h-8 w-8 rounded-full bg-white text-[#5B3A62] flex items-center justify-center shadow-sm">
                                    <i data-lucide="{{ $path['icon'] }}" class="w-4 h-4"></i>
                                </span>
                            </div>
                            <div class="p-5">
                                <h3 class="font-serif text-xl font-medium text-ink group-hover:text-[#5B3A62] transition">{{ $path['title'] }}</h3>
                                <p class="mt-2 text-xs leading-relaxed text-ink-muted">{{ $path['desc'] }}</p>
                            </div>
                        </div>
                        <div class="px-5 pb-5 text-xs font-semibold text-[#5B3A62]">
                            Explore &rarr;
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 4. Founders Section (2-Column Grid: Ankita & Vippul Vasudeva) --}}
    <x-founders-grid variant="home" />

    {{-- 5. The Divine Difference (3x2 Hairline Pillars) --}}
    <section class="bg-lavender-band py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-14">
                <span class="eyebrow-label justify-center">
                    <i data-lucide="sparkles" class="w-3.5 h-3.5"></i>
                    The Crystal ऊर्जा Difference
                </span>
                <h2 class="mt-2 font-serif text-3xl sm:text-4xl font-medium text-ink">Guidance that feels personal</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-10 gap-y-12" data-reveal-stagger>
                <div class="hairline-pillar reveal">
                    <i data-lucide="heart" class="w-5 h-5 text-[#C8A46B] icon-hover-pop"></i>
                    <h3 class="mt-3 font-serif text-xl font-medium text-ink">You, at the center</h3>
                    <p class="mt-1.5 text-xs leading-relaxed text-ink-muted">Your intentions, your questions, your individual spiritual journey.</p>
                </div>
                <div class="hairline-pillar reveal">
                    <i data-lucide="shield-check" class="w-5 h-5 text-[#C8A46B] icon-hover-pop"></i>
                    <h3 class="mt-3 font-serif text-xl font-medium text-ink">A trusted sanctuary</h3>
                    <p class="mt-1.5 text-xs leading-relaxed text-ink-muted">Respectful guidance and natural stones curated with care and discretion.</p>
                </div>
                <div class="hairline-pillar reveal">
                    <i data-lucide="sparkles" class="w-5 h-5 text-[#C8A46B] icon-hover-pop"></i>
                    <h3 class="mt-3 font-serif text-xl font-medium text-ink">Calm &amp; considered</h3>
                    <p class="mt-1.5 text-xs leading-relaxed text-ink-muted">A peaceful moment to pause, ground yourself, and invite clarity.</p>
                </div>
                <div class="hairline-pillar reveal">
                    <i data-lucide="gem" class="w-5 h-5 text-[#C8A46B] icon-hover-pop"></i>
                    <h3 class="mt-3 font-serif text-xl font-medium text-ink">Intention-led curation</h3>
                    <p class="mt-1.5 text-xs leading-relaxed text-ink-muted">Thoughtfully paired crystals and beads aligned with your personal focus.</p>
                </div>
                <div class="hairline-pillar reveal">
                    <i data-lucide="gift" class="w-5 h-5 text-[#C8A46B] icon-hover-pop"></i>
                    <h3 class="mt-3 font-serif text-xl font-medium text-ink">Meaningful gifting</h3>
                    <p class="mt-1.5 text-xs leading-relaxed text-ink-muted">Keepsake presentation crafted for personal milestones and teams.</p>
                </div>
                <div class="hairline-pillar reveal">
                    <i data-lucide="check" class="w-5 h-5 text-[#C8A46B] icon-hover-pop"></i>
                    <h3 class="mt-3 font-serif text-xl font-medium text-ink">Grounded in responsibility</h3>
                    <p class="mt-1.5 text-xs leading-relaxed text-ink-muted">Traditional spiritual perspectives, without exaggerated or medical claims.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- 6. 5-Step Journey --}}
    <section class="bg-cream-band py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-xl mx-auto mb-14">
                <span class="eyebrow-label justify-center">
                    <i data-lucide="sparkles" class="w-3.5 h-3.5"></i>
                    Simple Steps, Meaningful Beginnings
                </span>
                <h2 class="mt-2 font-serif text-3xl sm:text-4xl font-medium text-ink">Your journey starts here</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-8" data-reveal-stagger>
                @foreach ([
                    ['01', 'Explore', 'Discover crystals and meanings that resonate with you.'],
                    ['02', 'Choose', 'Select the piece or intention gift set tailored to your need.'],
                    ['03', 'Order', 'Enjoy effortless guest or member checkout in minutes.'],
                    ['04', 'Cleanse', 'Each piece is mindfully prepared and packed before dispatch.'],
                    ['05', 'Begin', 'Welcome calm intention into your daily ritual and space.'],
                ] as $step)
                    <div class="step-draw-line reveal pt-4">
                        <span class="font-serif text-2xl text-[#C8A46B]">{{ $step[0] }}</span>
                        <h3 class="mt-2 font-serif text-xl font-medium text-ink">{{ $step[1] }}</h3>
                        <p class="mt-1.5 text-xs leading-relaxed text-ink-muted">{{ $step[2] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 7. Reviews Section --}}
    <section class="bg-lavender-band py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <span class="eyebrow-label justify-center">
                    <i data-lucide="star" class="w-3.5 h-3.5"></i>
                    Client Reviews
                </span>
                <h2 class="mt-2 font-serif text-3xl sm:text-4xl font-medium text-ink">Reflections from our community</h2>
            </div>

            @php
                $displayReviews = $testimonials->isNotEmpty() ? $testimonials : collect([
                    (object) ['reviewer_name' => 'Ananya Kapoor', 'rating' => 5, 'comment' => 'The amethyst cluster arrived beautifully packed and brings such a peaceful presence to my study corner.', 'product' => (object) ['name' => 'Amethyst Serenity Collection']],
                    (object) ['reviewer_name' => 'Rohan Deshmukh', 'rating' => 5, 'comment' => 'Genuine stones, warm customer care, and effortless order tracking without even needing to create an account.', 'product' => (object) ['name' => 'Natural Pyrite Bracelet']],
                    (object) ['reviewer_name' => 'Meera Nair', 'rating' => 5, 'comment' => 'Ordered corporate Diwali hampers for our leadership team—every box felt thoughtful, refined, and authentic.', 'product' => (object) ['name' => 'Corporate Crystal Hampers']],
                ]);
            @endphp

            <div class="mobile-snap-row cols-3" data-reveal-stagger>
                @foreach ($displayReviews as $rev)
                    <div class="mobile-snap-card da-card-hover reveal bg-white border border-[#E6DCEB] p-7 flex flex-col justify-between shadow-card">
                        <div>
                            <div class="flex items-center gap-1 text-[#C8A46B] text-xs font-semibold">
                                @for ($s = 0; $s < (int) ($rev->rating ?? 5); $s++) ★ @endfor
                            </div>
                            <p class="mt-4 text-sm leading-relaxed text-ink">“{{ $rev->comment }}”</p>
                        </div>
                        <div class="mt-6 pt-4 border-t border-[#EFE8F5] text-xs text-ink-muted">
                            <strong class="text-[#5B3A62]">{{ $rev->reviewer_name }}</strong>
                            @if (!empty($rev->product?->name))
                                &bull; {{ $rev->product->name }}
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 8. Certifications & Authenticity Standards --}}
    <section class="bg-white py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <span class="eyebrow-label justify-center">
                    <i data-lucide="shield-check" class="w-3.5 h-3.5"></i>
                    Certifications &amp; Standards
                </span>
                <h2 class="mt-2 font-serif text-3xl sm:text-4xl font-medium text-ink">Verified authenticity in every piece</h2>
                <p class="mt-2 text-sm text-ink-muted">Guided by transparent sourcing, traditional craftsmanship, and ethical presentation.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6" data-reveal-stagger>
                <div class="da-card-hover reveal border border-[#EAE0F0] bg-cream-band p-6 text-center">
                    <div class="icon-hover-pop mx-auto h-12 w-12 rounded-full bg-white border border-[#C8A46B]/40 flex items-center justify-center text-[#5B3A62]">
                        <i data-lucide="gem" class="w-5 h-5"></i>
                    </div>
                    <h3 class="mt-4 font-serif text-xl font-medium text-ink">Natural Mineral Grade</h3>
                    <p class="mt-2 text-xs leading-relaxed text-ink-muted">100% genuine, hand-selected natural crystals without synthetic dyes.</p>
                </div>

                <div class="da-card-hover reveal border border-[#EAE0F0] bg-cream-band p-6 text-center">
                    <div class="icon-hover-pop mx-auto h-12 w-12 rounded-full bg-white border border-[#C8A46B]/40 flex items-center justify-center text-[#5B3A62]">
                        <i data-lucide="shield-check" class="w-5 h-5"></i>
                    </div>
                    <h3 class="mt-4 font-serif text-xl font-medium text-ink">Origin Verified</h3>
                    <p class="mt-2 text-xs leading-relaxed text-ink-muted">Traceable Nepalese Rudraksha &amp; ethically mined global mineral origins.</p>
                </div>

                <div class="da-card-hover reveal border border-[#EAE0F0] bg-cream-band p-6 text-center">
                    <div class="icon-hover-pop mx-auto h-12 w-12 rounded-full bg-white border border-[#C8A46B]/40 flex items-center justify-center text-[#5B3A62]">
                        <i data-lucide="sparkles" class="w-5 h-5"></i>
                    </div>
                    <h3 class="mt-4 font-serif text-xl font-medium text-ink">Ritually Cleansed</h3>
                    <p class="mt-2 text-xs leading-relaxed text-ink-muted">Every bracelet, cluster, and pendant is gently cleansed prior to sealing.</p>
                </div>

                <div class="da-card-hover reveal border border-[#EAE0F0] bg-cream-band p-6 text-center">
                    <div class="icon-hover-pop mx-auto h-12 w-12 rounded-full bg-white border border-[#C8A46B]/40 flex items-center justify-center text-[#5B3A62]">
                        <i data-lucide="check" class="w-5 h-5"></i>
                    </div>
                    <h3 class="mt-4 font-serif text-xl font-medium text-ink">Ethical Disclosures</h3>
                    <p class="mt-2 text-xs leading-relaxed text-ink-muted">Spiritual attributes shared respectfully as cultural traditions, never medical claims.</p>
                </div>
            </div>

            <div class="mt-10 flex flex-wrap items-center justify-center gap-3">
                <a href="{{ route('certificates.index') }}" class="btn-secondary btn-shimmer px-6 py-2.5 text-xs font-semibold">
                    View Official Certificates &rarr;
                </a>
                <a href="{{ route('gallery.index') }}" class="btn-secondary btn-shimmer px-6 py-2.5 text-xs font-semibold">
                    Explore Sanctuary Gallery
                </a>
            </div>
        </div>
    </section>

    {{-- 9. The Divine Journal --}}
    <section class="bg-lavender-band section-band">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto section-heading-gap">
                <span class="eyebrow-label justify-center">
                    <i data-lucide="sparkles" class="w-3.5 h-3.5"></i>
                    The Divine Journal
                </span>
                <h2 class="mt-2 font-serif text-3xl sm:text-4xl font-medium text-ink">A little wisdom for your journey</h2>
                <p class="mt-2 text-sm text-ink-muted">Reflections, crystal guides, and rituals for a more intentional life.</p>
            </div>

            @php
                $journalItems = $blogs->count() >= 3 ? $blogs : $blogs->concat(collect([
                    (object) ['title' => 'What Your Daily Stone Reveals About Intention', 'slug' => null, 'category' => 'Crystal Guides', 'excerpt' => 'Explore how natural minerals like Pyrite and Rose Quartz serve as gentle tactile reminders for clarity.', 'featured_image' => null],
                    (object) ['title' => 'Creating a Quiet Evening Sanctuary With Amethyst', 'slug' => null, 'category' => 'Mindful Rituals', 'excerpt' => 'Simple ways to pair violet amethyst clusters and candlelight for restful evening reflection.', 'featured_image' => null],
                    (object) ['title' => 'Understanding Authentic 5 Mukhi Rudraksha', 'slug' => null, 'category' => 'Sacred Traditions', 'excerpt' => 'How traditional Nepalese Rudraksha beads are knotted, cleansed, and worn during daily meditation.', 'featured_image' => null],
                ]))->take(3);
            @endphp

            <div class="mobile-snap-row cols-3" data-reveal-stagger>
                @foreach ($journalItems as $blog)
                    <a href="{{ $blog->slug ? route('blog.show', $blog->slug) : route('blog.index') }}" class="mobile-snap-card da-card-hover reveal group bg-white border border-[#E6DCEB] overflow-hidden flex flex-col justify-between shadow-card">
                        <div>
                            <div class="aspect-[16/10] bg-[#2C1633] overflow-hidden">
                                @php
                                    $hasCustomBlogImg = !empty($blog->featured_image);
                                    $blogSrc = $hasCustomBlogImg ? asset('storage/' . $blog->featured_image) : asset('images/thumbs/sanctuary-ritual-480.jpg');
                                @endphp
                                <img
                                    src="{{ $blogSrc }}"
                                    @if (! $hasCustomBlogImg)
                                        srcset="{{ asset('images/thumbs/sanctuary-ritual-480.jpg') }} 480w, {{ asset('images/sanctuary-ritual.jpg') }} 1200w"
                                        sizes="(max-width: 640px) 84vw, (max-width: 1024px) 46vw, 380px"
                                    @endif
                                    width="480"
                                    height="358"
                                    loading="lazy"
                                    alt="{{ $blog->title }}"
                                    class="h-full w-full object-cover da-card-img"
                                >
                            </div>
                            <div class="p-6">
                                <span class="eyebrow-label">{{ $blog->category ?: 'Crystal Wisdom' }}</span>
                                <h3 class="mt-2 font-serif text-2xl font-medium text-ink group-hover:text-[#5B3A62] transition">{{ $blog->title }}</h3>
                                @if (!empty($blog->excerpt))
                                    <p class="mt-2 text-xs leading-relaxed text-ink-muted line-clamp-2">{{ $blog->excerpt }}</p>
                                @endif
                            </div>
                        </div>
                        <div class="px-6 pb-6 text-xs font-semibold text-[#5B3A62]">Read the story &rarr;</div>
                    </a>
                @endforeach
            </div>

            <div class="mt-10 text-center">
                <a href="{{ route('blog.index') }}" class="btn-secondary px-6 py-2.5 text-xs font-semibold">
                    Explore the Journal &rarr;
                </a>
            </div>
        </div>
    </section>

    {{-- 10. FAQ Accordion --}}
    <section class="bg-cream-band py-20" x-data="{ openFaq: 0 }">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 reveal">
            <div class="text-center mb-12">
                <span class="eyebrow-label justify-center">
                    <i data-lucide="sparkles" class="w-3.5 h-3.5"></i>
                    A Few Things You Might Be Wondering
                </span>
                <h2 class="mt-2 font-serif text-3xl sm:text-4xl font-medium text-ink">Let's bring a little clarity</h2>
            </div>

            @php
                $faqs = [
                    ['Are Crystal ऊर्जा crystals natural and authentic?', 'Yes. Every stone and Rudraksha bead is ethically sourced, quality-checked, and left natural without synthetic enhancement.'],
                    ['Can I place an order without creating an account?', 'Yes. Both guest checkout and registered customer accounts are supported, and every guest receives a secure order tracking link.'],
                    ['How are crystals prepared before shipping?', 'Each piece is carefully inspected, gently cleansed, and packed in protective keepsake packaging prior to dispatch.'],
                    ['Do you offer bulk or corporate spiritual gifting?', 'Yes, we curate custom hampers for festivals, weddings, and corporate teams through our dedicated Gifting enquiry page.'],
                ];
            @endphp

            <div class="divide-y divide-[#E3D9EA] border-y border-[#E3D9EA]">
                @foreach ($faqs as $index => $faq)
                    <div>
                        <button
                            type="button"
                            @click="openFaq = openFaq === {{ $index }} ? null : {{ $index }}"
                            class="w-full py-5 flex items-center justify-between gap-4 text-left text-sm sm:text-base font-medium text-ink hover:text-[#5B3A62] transition"
                        >
                            <span>{{ $faq[0] }}</span>
                            <span class="text-lg text-[#5B3A62]" x-text="openFaq === {{ $index }} ? '−' : '+'"></span>
                        </button>
                        <div x-show="openFaq === {{ $index }}" x-cloak class="pb-5 text-sm leading-relaxed text-ink-muted">
                            {{ $faq[1] }}
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-8 text-center">
                <a href="{{ route('pages.faq') }}" class="text-xs font-semibold text-[#5B3A62] hover:underline">
                    View All Questions &rarr;
                </a>
            </div>
        </div>
    </section>

    {{-- 11. Bottom Soft-Lavender CTA Band (Above #4A2852 Footer) --}}
    <section class="bg-lavender-cta py-16 sm:py-20 text-center px-4">
        <div class="max-w-2xl mx-auto reveal">
            <span class="eyebrow-label justify-center">A New Chapter Awaits</span>
            <h2 class="mt-3 font-serif text-3xl sm:text-5xl font-medium leading-tight text-ink">
                Your journey towards clarity and harmony begins here.
            </h2>
            <p class="mt-3 text-sm text-ink-muted">Take a moment for yourself. Explore our curated sanctuary.</p>
            <div class="mt-7 flex flex-col sm:flex-row justify-center gap-3">
                <a href="{{ route('booking.create') }}" class="btn-primary btn-shimmer btn-cta-glow px-8 py-3.5 text-sm inline-flex items-center justify-center gap-2">
                    Book Your Appointment &rarr;
                </a>
                <a href="{{ route('shop') }}" class="btn-secondary btn-shimmer px-6 py-3.5 text-sm inline-flex items-center justify-center gap-2">
                    Explore Sanctuary Shop
                </a>
            </div>
        </div>
    </section>

    <script>
        function heroBannerSlider(total) {
            return {
                active: 0,
                total: total,
                timer: null,
                init() {
                    this.resume();
                },
                next() {
                    this.active = (this.active + 1) % this.total;
                },
                prev() {
                    this.active = (this.active - 1 + this.total) % this.total;
                },
                goTo(index) {
                    this.active = index;
                },
                pause() {
                    if (this.timer) {
                        clearInterval(this.timer);
                        this.timer = null;
                    }
                },
                resume() {
                    if (this.total > 1 && !this.timer) {
                        this.timer = setInterval(() => this.next(), 5000);
                    }
                },
            };
        }
    </script>
@endsection
