@extends('layouts.app')

@section('title', 'Official Certifications & Credentials — Ankita Garg | Divine Astrology')
@section('meta_description', 'Explore Ankita Garg’s verified professional diplomas in Lal Kitab Astrology and Crystal Healing from the Academy Of Vedic Vidya.')

@section('content')
    <div x-data="{ lightboxOpen: false, activeImg: '', activeTitle: '', activeSubtitle: '' }"
         @keydown.escape.window="lightboxOpen = false">

        {{-- 1. Hero Header Band --}}
        <section class="bg-lavender-band section-band-compact border-b border-[#E6DCEB]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <x-breadcrumb :items="[['label' => 'Certificates & Credentials']]" />

                <div class="mt-6 text-center max-w-3xl mx-auto">
                    <span class="eyebrow-label justify-center">
                        <i data-lucide="shield-check" class="w-3.5 h-3.5"></i>
                        Verified Credentials &bull; Academy Of Vedic Vidya
                    </span>
                    <h1 class="mt-3 font-serif text-4xl sm:text-5xl lg:text-6xl font-medium text-ink">
                        Professional Certifications
                    </h1>
                    <p class="mt-4 text-sm sm:text-base leading-relaxed text-ink-muted">
                        Every reading, consultation, and crystal curation at Divine Astrology &amp; Divine Blessing is anchored in formal training, ethical practice, and recognized certification awarded to founder <strong class="text-[#5B3A62] font-semibold">Ankita Garg</strong>.
                    </p>
                </div>
            </div>
        </section>

        {{-- 2. Dynamic Certificates Showcase Grid --}}
        <section class="bg-cream-band section-band">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                @if ($certificates->isNotEmpty())
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-10" data-reveal-stagger>
                        @foreach ($certificates as $cert)
                            <article class="da-card-hover reveal bg-white border border-[#E6DCEB] shadow-card overflow-hidden flex flex-col justify-between">
                                <div>
                                    {{-- Framed Certificate Visual --}}
                                    <div class="relative bg-[#F8F4FA] border-b border-[#EAE0F0] p-4 sm:p-6">
                                        @if ($cert->image_url)
                                            <button
                                                type="button"
                                                @click="activeImg = @js($cert->image_url); activeTitle = @js($cert->title); activeSubtitle = @js(($cert->recipient_name ? $cert->recipient_name . ' • ' : '') . ($cert->student_id ?? '')); lightboxOpen = true;"
                                                class="group block w-full overflow-hidden rounded border border-[#C8A46B]/45 bg-white shadow-sm cursor-zoom-in focus:outline-none"
                                                aria-label="Zoom {{ $cert->title }}"
                                            >
                                                <div class="aspect-[16/11] w-full overflow-hidden bg-white flex items-center justify-center p-2">
                                                    <img
                                                        src="{{ $cert->image_url }}"
                                                        alt="{{ $cert->title }} — {{ $cert->recipient_name }}"
                                                        class="max-h-full w-full object-contain da-card-img"
                                                    >
                                                </div>
                                            </button>
                                        @else
                                            <div class="aspect-[16/11] w-full flex items-center justify-center rounded border border-[#C8A46B]/40 bg-white text-[#5B3A62]">
                                                <i data-lucide="shield-check" class="w-12 h-12 text-[#C8A46B]"></i>
                                            </div>
                                        @endif

                                        @if ($cert->conferred_title)
                                            <span class="inline-flex items-center gap-1.5 mt-4 px-3 py-1 rounded-full bg-[#4A2852] text-white text-[10px] font-semibold uppercase tracking-[0.18em]">
                                                <i data-lucide="sparkles" class="w-3 h-3 text-[#C8A46B]"></i>
                                                {{ $cert->conferred_title }}
                                            </span>
                                        @endif
                                    </div>

                                    {{-- Certificate Details --}}
                                    <div class="p-6 sm:p-8">
                                        <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-[#A68249]">
                                            {{ $cert->issuing_institute }}
                                        </p>
                                        <h2 class="mt-2 font-serif text-2xl sm:text-3xl font-medium text-ink">
                                            {{ $cert->title }}
                                        </h2>
                                        @if ($cert->description)
                                            <p class="mt-3 text-sm leading-relaxed text-ink-muted">
                                                {{ $cert->description }}
                                            </p>
                                        @endif

                                        <dl class="mt-6 grid grid-cols-2 gap-4 border-t border-[#EFE8F5] pt-5 text-xs">
                                            <div>
                                                <dt class="text-[10px] uppercase tracking-wider text-ink-subtle font-semibold">Recipient</dt>
                                                <dd class="mt-1 font-semibold text-[#5B3A62]">{{ $cert->recipient_name }}</dd>
                                            </div>
                                            @if ($cert->student_id)
                                                <div>
                                                    <dt class="text-[10px] uppercase tracking-wider text-ink-subtle font-semibold">Student ID</dt>
                                                    <dd class="mt-1 font-mono font-semibold text-ink">{{ $cert->student_id }}</dd>
                                                </div>
                                            @endif
                                            @if ($cert->issued_date)
                                                <div>
                                                    <dt class="text-[10px] uppercase tracking-wider text-ink-subtle font-semibold">Issue Date</dt>
                                                    <dd class="mt-1 font-semibold text-ink">{{ $cert->issued_date }}</dd>
                                                </div>
                                            @endif
                                            @if ($cert->certificate_number)
                                                <div>
                                                    <dt class="text-[10px] uppercase tracking-wider text-ink-subtle font-semibold">Accreditation / No.</dt>
                                                    <dd class="mt-1 font-mono font-semibold text-ink">{{ $cert->certificate_number }}</dd>
                                                </div>
                                            @endif
                                        </dl>

                                        @if ($cert->accreditation_note)
                                            <p class="mt-4 rounded-md bg-lavender-band/70 border border-[#E6DCEB] px-3.5 py-2.5 text-[11px] leading-relaxed text-ink-muted">
                                                {{ $cert->accreditation_note }}
                                            </p>
                                        @endif
                                    </div>
                                </div>

                                <div class="px-6 sm:px-8 pb-6 flex flex-wrap items-center gap-3">
                                    @if ($cert->image_url)
                                        <button
                                            type="button"
                                            @click="activeImg = @js($cert->image_url); activeTitle = @js($cert->title); activeSubtitle = @js(($cert->recipient_name ? $cert->recipient_name . ' • ' : '') . ($cert->student_id ?? '')); lightboxOpen = true;"
                                            class="btn-primary btn-shimmer text-xs px-5 py-2.5"
                                        >
                                            View Full Certificate
                                        </button>
                                    @endif
                                    @if ($cert->pdf_url)
                                        <a href="{{ $cert->pdf_url }}" target="_blank" rel="noopener" class="btn-secondary btn-shimmer text-xs px-5 py-2.5">
                                            Open Original PDF
                                        </a>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    </div>
                @else
                    <x-empty-state
                        icon="shield-check"
                        title="Certifications will appear here shortly"
                        message="Professional diplomas and institutional credentials are managed from the Admin Console."
                    />
                @endif
            </div>
        </section>

        {{-- 3. Authenticity & Standards Pillars --}}
        <section class="bg-white py-16 sm:py-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-2xl mx-auto mb-12 reveal">
                    <span class="eyebrow-label justify-center">
                        <i data-lucide="sparkles" class="w-3.5 h-3.5"></i>
                        Sanctuary Standards
                    </span>
                    <h2 class="mt-2 font-serif text-3xl sm:text-4xl font-medium text-ink">Grounded in Education &amp; Integrity</h2>
                    <p class="mt-2 text-sm text-ink-muted">Formal study combined with compassionate, transparent guidance.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6" data-reveal-stagger>
                    <div class="da-card-hover reveal border border-[#EAE0F0] bg-cream-band p-6 text-center">
                        <div class="icon-hover-pop mx-auto h-12 w-12 rounded-full bg-white border border-[#C8A46B]/40 flex items-center justify-center text-[#5B3A62]">
                            <i data-lucide="shield-check" class="w-5 h-5"></i>
                        </div>
                        <h3 class="mt-4 font-serif text-xl font-medium text-ink">Verified Credentials</h3>
                        <p class="mt-2 text-xs leading-relaxed text-ink-muted">Formal diplomas in Lal Kitab Astrology and Crystal Healing with traceable Student IDs.</p>
                    </div>
                    <div class="da-card-hover reveal border border-[#EAE0F0] bg-cream-band p-6 text-center">
                        <div class="icon-hover-pop mx-auto h-12 w-12 rounded-full bg-white border border-[#C8A46B]/40 flex items-center justify-center text-[#5B3A62]">
                            <i data-lucide="gem" class="w-5 h-5"></i>
                        </div>
                        <h3 class="mt-4 font-serif text-xl font-medium text-ink">Natural Mineral Quality</h3>
                        <p class="mt-2 text-xs leading-relaxed text-ink-muted">Un-dyed natural crystals and Rudraksha selected responsibly with clear origin care.</p>
                    </div>
                    <div class="da-card-hover reveal border border-[#EAE0F0] bg-cream-band p-6 text-center">
                        <div class="icon-hover-pop mx-auto h-12 w-12 rounded-full bg-white border border-[#C8A46B]/40 flex items-center justify-center text-[#5B3A62]">
                            <i data-lucide="sparkles" class="w-5 h-5"></i>
                        </div>
                        <h3 class="mt-4 font-serif text-xl font-medium text-ink">Mindful Preparation</h3>
                        <p class="mt-2 text-xs leading-relaxed text-ink-muted">Each consultation and piece is handled with calm stillness and sacred respect.</p>
                    </div>
                    <div class="da-card-hover reveal border border-[#EAE0F0] bg-cream-band p-6 text-center">
                        <div class="icon-hover-pop mx-auto h-12 w-12 rounded-full bg-white border border-[#C8A46B]/40 flex items-center justify-center text-[#5B3A62]">
                            <i data-lucide="check" class="w-5 h-5"></i>
                        </div>
                        <h3 class="mt-4 font-serif text-xl font-medium text-ink">Ethical Disclosures</h3>
                        <p class="mt-2 text-xs leading-relaxed text-ink-muted">Thoughtful spiritual insight offered respectfully without guarantees or medical claims.</p>
                    </div>
                </div>
            </div>
        </section>

        {{-- 4. Bottom CTA --}}
        <section class="bg-lavender-cta py-16 text-center px-4">
            <div class="max-w-2xl mx-auto reveal">
                <span class="eyebrow-label justify-center">Experience Guided Clarity</span>
                <h2 class="mt-3 font-serif text-3xl sm:text-5xl font-medium text-ink">
                    Ready to connect with Ankita Garg?
                </h2>
                <p class="mt-3 text-sm text-ink-muted">Request a personal consultation or explore our sanctuary gallery.</p>
                <div class="mt-7 flex flex-col sm:flex-row justify-center gap-3">
                    <a href="{{ route('booking.create') }}" class="btn-primary btn-shimmer btn-cta-glow px-8 py-3.5 text-sm inline-flex items-center justify-center gap-2">
                        Book a Consultation &rarr;
                    </a>
                    <a href="{{ route('gallery.index') }}" class="btn-secondary btn-shimmer px-6 py-3.5 text-sm inline-flex items-center justify-center gap-2">
                        View Sanctuary Gallery
                    </a>
                </div>
            </div>
        </section>

        {{-- Fullscreen Lightbox Modal --}}
        <div
            x-show="lightboxOpen"
            x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-8 bg-[#1F1024]/85 backdrop-blur-sm"
            @click.self="lightboxOpen = false"
        >
            <div class="relative w-full max-w-5xl rounded-2xl bg-white p-3 sm:p-5 shadow-2xl border border-[#C8A46B]/40">
                <div class="flex items-start justify-between gap-4 pb-3 border-b border-[#EAE0F0]">
                    <div>
                        <h3 class="font-serif text-xl sm:text-2xl font-medium text-[#5B3A62]" x-text="activeTitle"></h3>
                        <p class="text-xs text-ink-muted mt-0.5" x-text="activeSubtitle"></p>
                    </div>
                    <button
                        type="button"
                        @click="lightboxOpen = false"
                        class="p-2 rounded-full hover:bg-lavender-band text-[#5B3A62] transition"
                        aria-label="Close lightbox"
                    >
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>
                <div class="mt-3 bg-[#FAF7F2] rounded-xl overflow-hidden flex items-center justify-center max-h-[78vh]">
                    <img :src="activeImg" :alt="activeTitle" class="max-h-[76vh] w-auto object-contain">
                </div>
            </div>
        </div>
    </div>
@endsection
