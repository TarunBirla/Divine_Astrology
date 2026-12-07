@props([
    'variant' => 'home',
])

<section class="{{ $variant === 'about' ? 'bg-cream-band' : 'bg-white' }} section-band">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 reveal">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <span class="eyebrow-label justify-center">
                <i data-lucide="sparkles" class="w-3.5 h-3.5"></i>
                Leadership &amp; Stewardship &bull; Divine Aura
            </span>
            <h2 class="mt-2 font-serif text-3xl sm:text-5xl font-medium text-ink">Meet Our Founders</h2>
            <p class="mt-3 text-sm sm:text-base text-ink-muted">
                Bridging authentic crystal healing, spiritual guidance, and purposeful brand stewardship.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-10" data-reveal-stagger>
            {{-- 1. Ankita --}}
            <article class="da-card-hover reveal rounded-2xl border border-[#E6DCEB] bg-cream-band/70 overflow-hidden shadow-card flex flex-col">
                <div class="aspect-[4/3] sm:aspect-[16/11] bg-[#2C1633] overflow-hidden relative">
                    <img
                        src="{{ asset('images/founders/ankita.jpg') }}"
                        alt="Ankita — Founder & Crystal Wellness Specialist, Divine Aura"
                        class="h-full w-full object-cover object-top da-card-img"
                    >
                    <div class="absolute inset-x-0 bottom-0 h-20 bg-gradient-to-t from-[#1F1024]/70 to-transparent pointer-events-none"></div>
                    <div class="absolute bottom-3.5 left-4 right-4 flex items-end justify-between gap-2 text-white">
                        <div>
                            <p class="font-serif text-2xl sm:text-3xl font-semibold leading-none">Ankita</p>
                            <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-[#E6C792] mt-1">
                                Founder &amp; Crystal Wellness Specialist
                            </p>
                        </div>
                    </div>
                </div>
                <div class="p-6 sm:p-8 flex-1 flex flex-col justify-between bg-white">
                    <div>
                        <p class="text-sm sm:text-[15px] leading-relaxed text-ink-muted">
                            Ankita, a certified practitioner across multiple holistic and spiritual modalities, founded Divine Aura with a heartfelt mission to bring authentic healing, positivity, and balance into everyday life. Through Divine Aura, she combines her deep knowledge of energy work with a passion for genuine, handpicked crystals—carefully selecting and energizing each piece to support your emotional well-being, spiritual alignment, and personal growth. Every crystal you find here is chosen with pure intention to help raise your vibration and bring peace and abundance into your space.
                        </p>
                    </div>
                    <div class="mt-6 pt-4 border-t border-[#EFE8F5] flex flex-wrap items-center gap-3">
                        <a href="{{ route('certificates.index') }}" class="text-xs font-semibold text-[#5B3A62] hover:text-[#A68249] transition">
                            View Verified Diplomas &rarr;
                        </a>
                        <a href="{{ route('booking.create') }}" class="text-xs font-semibold text-[#A68249] hover:text-[#5B3A62] transition">
                            Book Consultation &rarr;
                        </a>
                    </div>
                </div>
            </article>

            {{-- 2. Vippul Vasudeva --}}
            <article class="da-card-hover reveal rounded-2xl border border-[#E6DCEB] bg-cream-band/70 overflow-hidden shadow-card flex flex-col">
                <div class="aspect-[4/3] sm:aspect-[16/11] bg-[#2C1633] overflow-hidden relative">
                    <img
                        src="{{ asset('images/founders/vippul.jpg') }}"
                        alt="Vippul Vasudeva — Co-Founder & CEO, Divine Aura"
                        class="h-full w-full object-cover object-top da-card-img"
                    >
                    <div class="absolute inset-x-0 bottom-0 h-20 bg-gradient-to-t from-[#1F1024]/70 to-transparent pointer-events-none"></div>
                    <div class="absolute bottom-3.5 left-4 right-4 flex items-end justify-between gap-2 text-white">
                        <div>
                            <p class="font-serif text-2xl sm:text-3xl font-semibold leading-none">Vippul Vasudeva</p>
                            <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-[#E6C792] mt-1">
                                Co-Founder &amp; CEO
                            </p>
                        </div>
                    </div>
                </div>
                <div class="p-6 sm:p-8 flex-1 flex flex-col justify-between bg-white">
                    <div>
                        <p class="text-sm sm:text-[15px] leading-relaxed text-ink-muted">
                            As one of the driving forces behind the founding of Divine Aura, Vippul plays a pivotal role in establishing the brand’s vision, strategic direction, and long-term growth. As Co-Founder and CEO, he brings expertise in business strategy, operations management, brand development, and financial management, focusing on building a strong and sustainable business foundation. He is also actively involved in curating high-quality, authentic products that reflect Divine Aura’s commitment to quality, trust, and customer satisfaction. With a vision to bridge spirituality, astrology, and authentic energy products, he strives to establish Divine Aura as a trusted and recognised brand that creates meaningful value in people’s lives.
                        </p>
                    </div>
                    <div class="mt-6 pt-4 border-t border-[#EFE8F5] flex flex-wrap items-center gap-3">
                        <a href="{{ route('shop') }}" class="text-xs font-semibold text-[#5B3A62] hover:text-[#A68249] transition">
                            Explore Authentic Collection &rarr;
                        </a>
                        <a href="{{ route('gallery.index') }}" class="text-xs font-semibold text-[#A68249] hover:text-[#5B3A62] transition">
                            Sanctuary Gallery &rarr;
                        </a>
                    </div>
                </div>
            </article>
        </div>
    </div>
</section>
