@extends('layouts.app')

@section('title', 'Certificate of Authenticity | Crystal ऊर्जा')
@section('meta_description', 'Every Crystal ऊर्जा crystal is natural, ethically sourced & energized. View our Certificate of Authenticity and verified practitioner diplomas.')

@section('content')
    <div x-data="{ lightboxOpen: false, activeImg: '', activeTitle: '', activeSubtitle: '', certSearch: '' }"
         @keydown.escape.window="lightboxOpen = false">

        {{-- 1. Centered Editorial Certificate Title & Crystal ऊर्जा Standard (Inspired by World of Oorja) --}}
        <section class="bg-white pt-10 pb-14 sm:pt-14 sm:pb-16 border-b border-[#E4E2DC]">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-center mb-6">
                    <x-breadcrumb :items="[['label' => 'Certificate of Authenticity']]" />
                </div>

                <h1 class="font-serif text-3xl sm:text-5xl font-medium text-center text-[#1C1B1A] leading-[1.15]">
                    Certificate of Authenticity — High-Quality Crystals at Crystal ऊर्जा
                </h1>

                <div class="mt-10 space-y-6 text-sm sm:text-[15px] leading-relaxed text-[#3B3834]">
                    <div>
                        <p class="font-semibold uppercase tracking-[0.16em] text-xs text-[#86692E] mb-2">
                            The Crystal ऊर्जा Standard
                        </p>
                        <p class="font-serif text-xl sm:text-2xl text-[#1C1B1A] mb-2">
                            Our Promise of Purity, Power &amp; Provenance
                        </p>
                        <p>
                            At Crystal ऊर्जा, every bracelet, raw cluster, pyramid, tumble stone, and sacred Rudraksha mala goes through a strict <strong>4-Step Purity &amp; Authenticity Standard</strong>: responsibly sourced directly from trusted global mineral mines, verified for genuine AAA natural crystal grade without synthetic glass or dye enhancement, hand-knotted with care, and gently energized prior to dispatch.
                        </p>
                    </div>

                    <div class="pt-4 border-t border-[#E4E2DC] flex flex-wrap items-center justify-between gap-4">
                        <p class="text-xs sm:text-sm text-ink-muted">
                            Every order is backed by our transparent mineral provenance promise and founder-certified practice standards.
                        </p>
                        <a href="{{ route('shop') }}" class="inline-flex items-center gap-2 font-semibold text-xs uppercase tracking-[0.14em] text-[#5B3A62] hover:text-[#86692E] transition">
                            Explore Certified Collection &rarr;
                        </a>
                    </div>
                </div>
            </div>
        </section>

        {{-- 2. Sample Crystal Testing Certificate of Authenticity Specimen Card --}}
        <section class="bg-[#F4F3F0] py-14 sm:py-16 border-b border-[#E4E2DC]">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="mb-8 text-center sm:text-left">
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#86692E]">
                        Sample Lab &amp; Authenticity Identification Report
                    </p>
                    <p class="mt-2 text-sm text-[#3B3834]">
                        Every certified crystal piece carries a structured identification specification detailing its natural mineral group, Mohs hardness, provenance, and purity verdict.
                    </p>
                </div>

                {{-- Landscape ID Certificate Card --}}
                <div class="relative overflow-hidden bg-white border-2 border-[#C8A46B]/70 shadow-xl">
                    {{-- Diagonal Subtle Watermark --}}
                    <div class="pointer-events-none select-none absolute inset-0 flex items-center justify-center opacity-[0.045] -rotate-12">
                        <span class="font-serif text-5xl sm:text-7xl font-bold tracking-[0.2em] uppercase text-[#4A2852]">CRYSTAL ऊर्जा</span>
                    </div>

                    {{-- Card Header --}}
                    <div class="px-5 sm:px-8 py-4 border-b border-[#E4E2DC] flex flex-wrap items-center justify-between gap-4 bg-[#FAF7F2]">
                        <div class="flex items-center gap-3">
                            <img
                                src="{{ asset('images/newlogo-sm.png') }}?v=2"
                                srcset="{{ asset('images/newlogo-sm.png') }}?v=2 360w, {{ asset('images/newlogo.png') }}?v=2 1024w"
                                sizes="122px"
                                width="122"
                                height="40"
                                alt="Crystal ऊर्जा"
                                class="h-10 w-auto rounded-lg object-contain"
                            >
                            <div>
                                <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-[#4A2852]">Crystal ऊर्जा Quality &amp; Gemological Desk</p>
                                <p class="text-[11px] text-ink-muted">Jaipur &amp; Mumbai, India &bull; www.divineaura.in</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="text-[10px] font-semibold uppercase tracking-wider text-ink-subtle block">Report Reference</span>
                            <span class="font-mono text-sm font-bold text-[#8A3B2E]">DA-AUTH-37432</span>
                        </div>
                    </div>

                    {{-- Title Ribbon --}}
                    <div class="bg-[#4A2852] text-white text-center py-2 px-4 text-xs sm:text-sm font-semibold uppercase tracking-[0.22em]">
                        Natural Crystal &amp; Gemstone Identification Report
                    </div>

                    {{-- Card Body --}}
                    <div class="relative p-5 sm:p-8 grid grid-cols-1 md:grid-cols-12 gap-6 items-center">
                        <div class="md:col-span-8 space-y-3 text-xs sm:text-sm">
                            <div class="flex flex-wrap items-baseline justify-between gap-2 pb-2 border-b border-[#EFE8F5]">
                                <span class="font-serif text-xl sm:text-2xl font-semibold text-[#1C1B1A]">Natural Amethyst &amp; Pyrite Edition</span>
                                <span class="text-xs font-mono font-bold text-[#8A3B2E]">#DA-2026-09</span>
                            </div>

                            <dl class="space-y-2">
                                <div class="grid grid-cols-12 gap-2">
                                    <dt class="col-span-5 sm:col-span-4 font-semibold text-ink-muted">Species / Group :</dt>
                                    <dd class="col-span-7 sm:col-span-8 font-medium text-[#1C1B1A]">NATURAL QUARTZ / SILICATE MINERAL</dd>
                                </div>
                                <div class="grid grid-cols-12 gap-2">
                                    <dt class="col-span-5 sm:col-span-4 font-semibold text-ink-muted">Mohs Hardness :</dt>
                                    <dd class="col-span-7 sm:col-span-8 font-medium text-[#1C1B1A]">6.5 – 7.0 (Genuine Earth-Mined)</dd>
                                </div>
                                <div class="grid grid-cols-12 gap-2">
                                    <dt class="col-span-5 sm:col-span-4 font-semibold text-ink-muted">Treatment :</dt>
                                    <dd class="col-span-7 sm:col-span-8 font-medium text-[#1C1B1A]">Untreated &bull; Unheated &bull; No Synthetic Dye</dd>
                                </div>
                                <div class="grid grid-cols-12 gap-2">
                                    <dt class="col-span-5 sm:col-span-4 font-semibold text-ink-muted">Issued To :</dt>
                                    <dd class="col-span-7 sm:col-span-8 font-bold text-[#8A3B2E]">TO WHOM IT MAY CONCERN</dd>
                                </div>
                                <div class="grid grid-cols-12 gap-2">
                                    <dt class="col-span-5 sm:col-span-4 font-semibold text-ink-muted">Curation Standard :</dt>
                                    <dd class="col-span-7 sm:col-span-8 font-medium text-[#1C1B1A]">Cleansed &amp; Hand-Inspected by Certified Practitioner</dd>
                                </div>
                            </dl>
                        </div>

                        <div class="md:col-span-4 flex flex-col items-center text-center gap-3 border-t md:border-t-0 md:border-l border-[#E4E2DC] pt-5 md:pt-0 md:pl-6">
                            <div class="h-24 w-24 rounded-lg border border-[#E4E2DC] bg-[#FAF7F2] p-1.5 overflow-hidden">
                                <img
                                    src="{{ asset('images/thumbs/products/prod-amethyst-cluster.jpg') }}"
                                    srcset="{{ asset('images/thumbs/products/prod-amethyst-cluster.jpg') }} 480w, {{ asset('images/products/prod-amethyst-cluster.jpg') }} 1376w"
                                    sizes="(max-width: 640px) 80vw, 240px"
                                    width="480"
                                    height="268"
                                    loading="lazy"
                                    alt="Sample Certified Natural Crystal"
                                    class="h-full w-full object-cover rounded"
                                >
                            </div>
                            <span class="text-xs font-bold uppercase tracking-wider text-[#8A3B2E]">
                                Natural Crystal Verified
                            </span>
                            <div class="inline-flex items-center gap-1.5 rounded-full border border-[#C8A46B] bg-[#FAF7F2] px-3 py-1 text-[10px] font-semibold uppercase tracking-widest text-[#4A2852]">
                                <i data-lucide="shield-check" class="w-3.5 h-3.5 text-[#86692E]"></i>
                                Seal of Provenance
                            </div>
                            <div class="pt-1">
                                <p class="font-serif italic text-base text-[#4A2852] leading-none">Ankita</p>
                                <p class="text-[10px] uppercase tracking-wider text-ink-subtle mt-1">Founder &amp; Crystal Specialist</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- 3. Official Practitioner Credentials & Diplomas (Dynamic from Admin + Instant Search) --}}
        <section class="bg-cream-band py-16 sm:py-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10">
                    <div>
                        <span class="eyebrow-label">
                            <i data-lucide="shield-check" class="w-3.5 h-3.5"></i>
                            Practitioner Accreditations &bull; Academy Of Vedic Vidya
                        </span>
                        <h2 class="mt-2 font-serif text-3xl sm:text-4xl font-medium text-[#1C1B1A]">
                            Official Diplomas &amp; Lab Identification Certificates
                        </h2>
                        <p class="mt-2 text-sm text-ink-muted max-w-2xl">
                            Inspect our founder’s formal accreditations and independent gemological crystal identification certificates. Filter below by title, Stock Code, or Student ID.
                        </p>
                    </div>
                    <div class="w-full md:w-72">
                        <input
                            type="text"
                            x-model="certSearch"
                            placeholder="Verify by Stock Code, Student ID, or title..."
                            class="input-luxury !py-2.5 text-xs bg-white"
                        >
                    </div>
                </div>

                @if ($certificates->isNotEmpty())
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-10" data-reveal-stagger>
                        @foreach ($certificates as $cert)
                            @php
                                $searchHaystack = strtolower($cert->title . ' ' . $cert->issuing_institute . ' ' . $cert->student_id . ' ' . $cert->certificate_number . ' ' . $cert->recipient_name . ' ' . $cert->conferred_title);
                            @endphp
                            <article
                                x-show="certSearch.trim() === '' || @js($searchHaystack).includes(certSearch.trim().toLowerCase())"
                                class="da-card-hover reveal bg-white border border-[#E6DCEB] shadow-card overflow-hidden flex flex-col justify-between"
                            >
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
                                                    @php $certThumb = \App\Models\ProductImage::resolveThumbUrl($cert->image_path) ?: $cert->image_url; @endphp
                                                    <img
                                                        src="{{ $certThumb }}"
                                                        @if ($certThumb !== $cert->image_url)
                                                            srcset="{{ $certThumb }} 640w, {{ $cert->image_url }} 1200w"
                                                            sizes="(max-width: 1024px) 90vw, 520px"
                                                        @endif
                                                        width="640"
                                                        height="440"
                                                        loading="lazy"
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
                                        <h3 class="mt-2 font-serif text-2xl sm:text-3xl font-medium text-ink">
                                            {{ $cert->title }}
                                        </h3>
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

        {{-- 4. 4-Step Authenticity & Sanctuary Standards Pillars --}}
        <section class="bg-white py-16 sm:py-20 border-t border-[#E4E2DC]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-2xl mx-auto mb-12 reveal">
                    <span class="eyebrow-label justify-center">
                        <i data-lucide="sparkles" class="w-3.5 h-3.5"></i>
                        Sanctuary Standards
                    </span>
                    <h2 class="mt-2 font-serif text-3xl sm:text-4xl font-medium text-ink">4 Pillars of Purity &amp; Integrity</h2>
                    <p class="mt-2 text-sm text-ink-muted">Mine-direct mineral sourcing paired with formal practitioner guidance.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6" data-reveal-stagger>
                    <div class="da-card-hover reveal border border-[#EAE0F0] bg-cream-band p-6 text-center">
                        <div class="icon-hover-pop mx-auto h-12 w-12 rounded-full bg-white border border-[#C8A46B]/40 flex items-center justify-center text-[#5B3A62]">
                            <i data-lucide="shield-check" class="w-5 h-5"></i>
                        </div>
                        <h3 class="mt-4 font-serif text-xl font-medium text-ink">Verified Provenance</h3>
                        <p class="mt-2 text-xs leading-relaxed text-ink-muted">Ethically sourced AAA-grade crystals with honest mineral origin.</p>
                    </div>
                    <div class="da-card-hover reveal border border-[#EAE0F0] bg-cream-band p-6 text-center">
                        <div class="icon-hover-pop mx-auto h-12 w-12 rounded-full bg-white border border-[#C8A46B]/40 flex items-center justify-center text-[#5B3A62]">
                            <i data-lucide="gem" class="w-5 h-5"></i>
                        </div>
                        <h3 class="mt-4 font-serif text-xl font-medium text-ink">ISO &amp; Recognized Study</h3>
                        <p class="mt-2 text-xs leading-relaxed text-ink-muted">ISO 9001:2015 QMS certified &amp; #startupindia accredited academy training.</p>
                    </div>
                    <div class="da-card-hover reveal border border-[#EAE0F0] bg-cream-band p-6 text-center">
                        <div class="icon-hover-pop mx-auto h-12 w-12 rounded-full bg-white border border-[#C8A46B]/40 flex items-center justify-center text-[#5B3A62]">
                            <i data-lucide="sparkles" class="w-5 h-5"></i>
                        </div>
                        <h3 class="mt-4 font-serif text-xl font-medium text-ink">Energised Before Dispatch</h3>
                        <p class="mt-2 text-xs leading-relaxed text-ink-muted">Every bracelet, cluster, and pendant is mindfully cleansed prior to sealing.</p>
                    </div>
                    <div class="da-card-hover reveal border border-[#EAE0F0] bg-cream-band p-6 text-center">
                        <div class="icon-hover-pop mx-auto h-12 w-12 rounded-full bg-white border border-[#C8A46B]/40 flex items-center justify-center text-[#5B3A62]">
                            <i data-lucide="heart" class="w-5 h-5"></i>
                        </div>
                        <h3 class="mt-4 font-serif text-xl font-medium text-ink">Ethical Guidance</h3>
                        <p class="mt-2 text-xs leading-relaxed text-ink-muted">Warm personal consultations with clear, respectful spiritual boundaries.</p>
                    </div>
                </div>
            </div>
        </section>

        {{-- Full-Screen Certificate Zoom Modal --}}
        <div
            x-show="lightboxOpen"
            x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#1F1024]/85 backdrop-blur-sm"
            @click.self="lightboxOpen = false"
            role="dialog"
            aria-modal="true"
        >
            <div class="relative max-w-4xl w-full rounded-2xl bg-white p-4 sm:p-6 shadow-2xl border border-[#C8A46B]/50">
                <div class="flex items-start justify-between gap-4 pb-3 border-b border-ivory-deep">
                    <div>
                        <h3 class="font-serif text-xl sm:text-2xl font-semibold text-celestial" x-text="activeTitle"></h3>
                        <p class="text-xs text-ink-muted mt-0.5" x-text="activeSubtitle"></p>
                    </div>
                    <button type="button" @click="lightboxOpen = false" class="p-2 rounded-full hover:bg-lavender-band text-celestial" aria-label="Close">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>
                <div class="mt-4 max-h-[75vh] overflow-auto flex items-center justify-center bg-[#FAF7F2] rounded-xl p-3">
                    <img :src="activeImg" :alt="activeTitle" width="800" height="560" class="max-h-[70vh] w-auto object-contain rounded">
                </div>
            </div>
        </div>
    </div>
@endsection
