@props([
    'variant' => 'home',
])

@php
    $founderJsonFlags = JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE;
    $orgId = route('home') . '#organization';
    $foundersPersonLd = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'Person',
                '@id' => route('home') . '#founder-1',
                'name' => 'Ankita Garg',
                'jobTitle' => 'Co-Founder & CEO, Certified Crystal Healer & Lal Kitab Astrologer',
                'image' => url(asset('images/thumbs/founders/ankita-600.jpg')) . '?v=2',
                'url' => url('/about-us'),
                'worksFor' => ['@id' => $orgId],
                'knowsAbout' => ['Crystal Healing', 'Lal Kitab Astrology', 'Rudraksha', 'Tarot & Numerology'],
            ],
            [
                '@type' => 'Person',
                '@id' => route('home') . '#founder-2',
                'name' => 'Vippul Vasudeva',
                'jobTitle' => 'Founder & Crystal Wellness Specialist',
                'image' => url(asset('images/thumbs/founders/vippul-600.jpg')),
                'url' => url('/about-us'),
                'worksFor' => ['@id' => $orgId],
                'knowsAbout' => ['Natural Healing Crystals', 'Mineral Authenticity', 'Spiritual Wellness'],
            ],
        ],
    ];
@endphp
<script type="application/ld+json">{!! json_encode($foundersPersonLd, $founderJsonFlags) !!}</script>

<section class="{{ $variant === 'about' ? 'bg-cream-band' : 'bg-white' }} section-band">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 reveal">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <span class="eyebrow-label justify-center">
                <i data-lucide="sparkles" class="w-3.5 h-3.5"></i>
                Leadership &amp; Stewardship &bull; Crystal ऊर्जा
            </span>
            <h2 class="mt-2 font-serif text-3xl sm:text-5xl font-medium text-ink">Meet Our Founders</h2>
            <p class="mt-3 text-sm sm:text-base text-ink-muted">
                Bridging authentic crystal healing, spiritual guidance, and purposeful brand stewardship.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 lg:gap-8 items-stretch" data-reveal-stagger>
            {{-- 1. Ankita Garg --}}
            <article class="da-card-hover reveal founder-card">
                <div>
                    <div class="founder-card-head">
                        <div class="founder-avatar-wrap">
                            <img
                                src="{{ asset('images/thumbs/founders/ankita-320.jpg') }}?v=2"
                                srcset="{{ asset('images/thumbs/founders/ankita-320.jpg') }}?v=2 320w, {{ asset('images/thumbs/founders/ankita-600.jpg') }}?v=2 600w"
                                sizes="(max-width: 399px) 260px, 300px"
                                width="300"
                                height="300"
                                loading="lazy"
                                alt="Ankita Garg — Founder & Crystal Wellness Specialist, Crystal ऊर्जा"
                                class="founder-avatar-img"
                            >
                        </div>
                        <div class="min-w-0 w-full">
                            <h3 class="founder-name">Ankita Garg</h3>
                            <p class="founder-role">Founder &amp; Crystal Wellness Specialist</p>
                        </div>
                    </div>

                    <p class="founder-bio">
                        Ankita, a certified practitioner across multiple holistic and spiritual modalities, founded Crystal ऊर्जा with a heartfelt mission to bring authentic healing, positivity, and balance into everyday life. Through Crystal ऊर्जा, she combines her deep knowledge of energy work with a passion for genuine, handpicked crystals—carefully selecting and energizing each piece to support your emotional well-being, spiritual alignment, and personal growth. Every crystal you find here is chosen with pure intention to help raise your vibration and bring peace and abundance into your space.
                    </p>
                </div>

                <div class="mt-6 pt-4 border-t border-[#EFE8F5] flex flex-wrap items-center justify-center sm:justify-start gap-4">
                    <a href="{{ route('certificates.index') }}" class="text-xs font-semibold text-[#5B3A62] hover:text-[#A68249] transition">
                        View Verified Diplomas &rarr;
                    </a>
                    <a href="{{ route('booking.create') }}" class="text-xs font-semibold text-[#A68249] hover:text-[#5B3A62] transition">
                        Book Consultation &rarr;
                    </a>
                </div>
            </article>

            {{-- 2. Vippul Vasudeva --}}
            <article class="da-card-hover reveal founder-card">
                <div>
                    <div class="founder-card-head">
                        <div class="founder-avatar-wrap">
                            <img
                                src="{{ asset('images/thumbs/founders/vippul-320.jpg') }}"
                                srcset="{{ asset('images/thumbs/founders/vippul-320.jpg') }} 320w, {{ asset('images/thumbs/founders/vippul-600.jpg') }} 600w"
                                sizes="(max-width: 399px) 260px, 300px"
                                width="300"
                                height="300"
                                loading="lazy"
                                alt="Vippul Vasudeva — Co-Founder & CEO, Crystal ऊर्जा"
                                class="founder-avatar-img"
                            >
                        </div>
                        <div class="min-w-0 w-full">
                            <h3 class="founder-name">Vippul Vasudeva</h3>
                            <p class="founder-role">Co-Founder &amp; CEO</p>
                        </div>
                    </div>

                    <p class="founder-bio">
                        As one of the driving forces behind the founding of Crystal ऊर्जा, Vippul plays a pivotal role in establishing the brand’s vision, strategic direction, and long-term growth. As Co-Founder and CEO, he brings expertise in business strategy, operations management, brand development, and financial management, focusing on building a strong and sustainable business foundation. He is also actively involved in curating high-quality, authentic products that reflect Crystal ऊर्जा’s commitment to quality, trust, and customer satisfaction. With a vision to bridge spirituality, astrology, and authentic energy products, he strives to establish Crystal ऊर्जा as a trusted and recognised brand that creates meaningful value in people’s lives.
                    </p>
                </div>

                <div class="mt-6 pt-4 border-t border-[#EFE8F5] flex flex-wrap items-center gap-4">
                    <a href="{{ route('shop') }}" class="text-xs font-semibold text-[#5B3A62] hover:text-[#A68249] transition">
                        Explore Authentic Collection &rarr;
                    </a>
                </div>
            </article>
        </div>
    </div>
</section>
