@extends('layouts.app')

@section('title', ($page->seo_title ?: 'About Us') . ' — Divine Astrology')
@section('meta_description', $page->seo_description ?: 'Rooted in clarity. Guided by intention. Discover the story, mission, and vision of Divine Astrology.')

@section('content')
    {{-- 1. Page Intro Banner (Soft Lavender Band) --}}
    <section class="bg-lavender-band py-16 sm:py-20 text-center px-4 border-b border-[#E6DCEB]">
        <div class="max-w-3xl mx-auto">
            <div class="flex justify-center">
                <x-breadcrumb :items="[['label' => 'About Us']]" />
            </div>
            <div class="mt-6">
                <span class="eyebrow-label justify-center">
                    <i data-lucide="sparkles" class="w-3.5 h-3.5"></i>
                    About Divine Astrology
                </span>
            </div>
            <h1 class="mt-3 font-serif text-4xl sm:text-5xl lg:text-6xl font-medium text-ink">A space to reconnect</h1>
            <p class="mt-3 text-sm sm:text-base text-ink-muted">
                Rooted in clarity. Guided by intention. Created for your journey.
            </p>
        </div>
    </section>

    {{-- 2. Founder Story (Warm Cream Band) --}}
    <section class="bg-cream-band section-band">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 reveal">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">
                <div class="lg:col-span-5">
                    <div class="arch-frame-wrap arch-reveal">
                        <div class="arch-frame-outline"></div>
                        <div class="arch-frame-img shadow-luxury">
                            <img src="{{ asset('images/founder-ankita.jpg') }}" alt="Ankita Garg — Founder, Divine Blessing" class="h-full w-full object-cover object-top">
                        </div>
                        <div class="arch-caption-card arch-caption-float">
                            <p class="font-serif italic text-xl text-[#5B3A62]">Ankita Garg</p>
                            <p class="text-[10px] font-semibold uppercase tracking-[0.18em] text-[#A68249] mt-0.5">Founder, Divine Blessing</p>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-7">
                    <span class="eyebrow-label">
                        <i data-lucide="sparkles" class="w-3.5 h-3.5"></i>
                        Meet Your Guide
                    </span>
                    <h2 class="mt-3 font-serif text-4xl sm:text-5xl font-medium leading-[1.12] text-ink">
                        A compassionate heart.<br>
                        A meaningful connection.
                    </h2>
                    <p class="mt-5 text-sm sm:text-base leading-relaxed text-ink-muted">
                        Divine Astrology &amp; Divine Blessing is a space for thoughtful spiritual living, founded by Ankita Garg. Through ethically sourced natural crystals, authentic Rudraksha beads, and intention-led keepsakes, our focus is simple: to help you pause, reflect, and reconnect with what matters to you.
                    </p>
                    <p class="mt-4 text-sm sm:text-base leading-relaxed text-ink-muted">
                        Every journey is personal. Every conversation begins with listening. Here, you are met with warmth, transparency, and an approach that keeps your own choices at the center.
                    </p>
                    <p class="mt-5 font-serif italic text-xl text-[#5B3A62]">With light &amp; intention</p>
                    <div class="mt-6 flex flex-wrap gap-3">
                        <a href="{{ route('certificates.index') }}" class="btn-secondary btn-shimmer px-5 py-2.5 text-xs font-semibold">
                            View Verified Certificates &rarr;
                        </a>
                        <a href="{{ route('gallery.index') }}" class="btn-secondary btn-shimmer px-5 py-2.5 text-xs font-semibold">
                            Sanctuary Gallery
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. Mission & Vision (Soft Lavender Band) --}}
    <section class="bg-lavender-band py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 lg:gap-16" data-reveal-stagger>
                <div class="reveal">
                    <span class="eyebrow-label">
                        <i data-lucide="sparkles" class="w-3.5 h-3.5"></i>
                        Our Mission
                    </span>
                    <h2 class="mt-3 font-serif text-3xl sm:text-4xl font-medium text-ink">Clarity, with compassion</h2>
                    <p class="mt-4 text-sm sm:text-base leading-relaxed text-ink-muted">
                        To offer a welcoming, gentle space where natural crystals, sacred Rudraksha, and mindful spiritual tools support calm reflection—helping people navigate everyday life with steadiness and grace.
                    </p>
                </div>

                <div class="reveal">
                    <span class="eyebrow-label">
                        <i data-lucide="sparkles" class="w-3.5 h-3.5"></i>
                        Our Vision
                    </span>
                    <h2 class="mt-3 font-serif text-3xl sm:text-4xl font-medium text-ink">A more mindful journey</h2>
                    <p class="mt-4 text-sm sm:text-base leading-relaxed text-ink-muted">
                        To cultivate a spiritual marketplace grounded in trust, personal agency, and authentic craftsmanship—encouraging possibility and inner calm, never fear, dependency, or exaggerated promises.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- 4. Approach & Ethical Boundaries (White / Cream Narrow Editorial Block) --}}
    <section class="bg-white py-20 px-4">
        <div class="max-w-3xl mx-auto space-y-12" data-reveal-stagger>
            <div class="reveal">
                <h2 class="font-serif text-3xl sm:text-4xl font-medium text-ink">A personal, thoughtful approach</h2>
                <p class="mt-4 text-sm sm:text-base leading-relaxed text-ink-muted">
                    No two paths are alike. Whether you are drawn to Pyrite for workspace focus, Rose Quartz for warmth, Amethyst for quiet evenings, or a traditional 5 Mukhi Rudraksha mala for daily meditation, our collections are organized around your intentions rather than rigid formulas.
                </p>
            </div>

            <div class="reveal">
                <h2 class="font-serif text-3xl sm:text-4xl font-medium text-ink">Your own wisdom matters</h2>
                <p class="mt-4 text-sm sm:text-base leading-relaxed text-ink-muted">
                    Spiritual crystals and traditional astrological tools are offered strictly as mindful companions for personal reflection and cultural tradition. They do not replace medical, legal, or financial advice, and carry no guaranteed outcomes—your own discernment and well-being always come first.
                </p>
            </div>
        </div>
    </section>

    {{-- 5. Core Principles Grid (Soft Lavender Band — 3x2 Hairline Pillars) --}}
    <section class="bg-lavender-band py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-14">
                <span class="eyebrow-label justify-center">
                    <i data-lucide="sparkles" class="w-3.5 h-3.5"></i>
                    The Divine Astrology Difference
                </span>
                <h2 class="mt-2 font-serif text-3xl sm:text-4xl font-medium text-ink">Guidance that feels personal</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-10 gap-y-12" data-reveal-stagger>
                <div class="hairline-pillar reveal">
                    <i data-lucide="heart" class="w-5 h-5 text-[#C8A46B] icon-hover-pop"></i>
                    <h3 class="mt-3 font-serif text-xl font-medium text-ink">You, at the center</h3>
                    <p class="mt-1.5 text-xs leading-relaxed text-ink-muted">Your questions, your intentions, your individual spiritual journey.</p>
                </div>
                <div class="hairline-pillar reveal">
                    <i data-lucide="shield-check" class="w-5 h-5 text-[#C8A46B] icon-hover-pop"></i>
                    <h3 class="mt-3 font-serif text-xl font-medium text-ink">A private space</h3>
                    <p class="mt-1.5 text-xs leading-relaxed text-ink-muted">Respectful customer support handled with care and discretion.</p>
                </div>
                <div class="hairline-pillar reveal">
                    <i data-lucide="sparkles" class="w-5 h-5 text-[#C8A46B] icon-hover-pop"></i>
                    <h3 class="mt-3 font-serif text-xl font-medium text-ink">Calm &amp; considered</h3>
                    <p class="mt-1.5 text-xs leading-relaxed text-ink-muted">A peaceful moment to pause and reconnect with yourself.</p>
                </div>
                <div class="hairline-pillar reveal">
                    <i data-lucide="gem" class="w-5 h-5 text-[#C8A46B] icon-hover-pop"></i>
                    <h3 class="mt-3 font-serif text-xl font-medium text-ink">Ethically sourced</h3>
                    <p class="mt-1.5 text-xs leading-relaxed text-ink-muted">Natural stones and Rudraksha selected with transparent origin care.</p>
                </div>
                <div class="hairline-pillar reveal">
                    <i data-lucide="mail" class="w-5 h-5 text-[#C8A46B] icon-hover-pop"></i>
                    <h3 class="mt-3 font-serif text-xl font-medium text-ink">An open conversation</h3>
                    <p class="mt-1.5 text-xs leading-relaxed text-ink-muted">Ask questions freely about sizing, care, or gifting—never pressured.</p>
                </div>
                <div class="hairline-pillar reveal">
                    <i data-lucide="check" class="w-5 h-5 text-[#C8A46B] icon-hover-pop"></i>
                    <h3 class="mt-3 font-serif text-xl font-medium text-ink">Grounded in responsibility</h3>
                    <p class="mt-1.5 text-xs leading-relaxed text-ink-muted">Spiritual perspectives, without guarantees or medical claims.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- 6. Bottom CTA Band --}}
    <section class="bg-lavender-cta py-16 sm:py-20 text-center px-4">
        <div class="max-w-2xl mx-auto reveal">
            <span class="eyebrow-label justify-center">A New Chapter Awaits</span>
            <h2 class="mt-3 font-serif text-3xl sm:text-5xl font-medium leading-tight text-ink">
                Your journey towards clarity and harmony begins here.
            </h2>
            <p class="mt-3 text-sm text-ink-muted">Take a moment for yourself. Let’s connect.</p>
            <div class="mt-7 flex flex-wrap justify-center gap-3">
                <a href="{{ route('booking.create') }}" class="btn-primary btn-shimmer px-8 py-3.5 text-sm inline-flex items-center gap-2">
                    Book Your Appointment &rarr;
                </a>
                <a href="{{ route('shop') }}" class="btn-secondary btn-shimmer px-6 py-3.5 text-sm inline-flex items-center gap-2">
                    Explore Sanctuary Shop
                </a>
            </div>
        </div>
    </section>
@endsection
