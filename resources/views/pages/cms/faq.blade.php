@extends('layouts.app')

@section('title', ($page->seo_title ?: $page->title) . ' — Crystal ऊर्जा')
@section('meta_description', $page->seo_description ?: 'Answers on crystal authenticity, cleansing, care, payments, COD, shipping timelines, and unboxing video claims at Crystal ऊर्जा.')

@php
    $faqGroups = $faqGroups ?? app(\App\Services\FaqService::class)->getFaqGroups($page ?? null);

    $jsonFlags = JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE;
    $faqEntities = [];
    foreach ($faqGroups as $group) {
        foreach ($group['items'] as $item) {
            $faqEntities[] = [
                '@type' => 'Question',
                'name' => $item['q'],
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($item['a']), ENT_QUOTES, 'UTF-8'))),
                ],
            ];
        }
    }
    $faqPageLd = [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => $faqEntities,
    ];
    $breadcrumbLd = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => $page->title, 'item' => route('pages.faq')],
        ],
    ];
@endphp

@push('meta')
    <script type="application/ld+json">{!! json_encode($faqPageLd, $jsonFlags) !!}</script>
    <script type="application/ld+json">{!! json_encode($breadcrumbLd, $jsonFlags) !!}</script>
@endpush

@section('content')
    <div class="bg-ivory-soft border-b border-ivory-deep py-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-breadcrumb :items="[['label' => $page->title]]" />
            <span class="mt-4 eyebrow-label">
                <i data-lucide="sparkles" class="w-3.5 h-3.5"></i>
                A Few Things You Might Be Wondering
            </span>
            <h1 class="mt-2 font-serif text-4xl sm:text-5xl font-semibold text-celestial">{{ $page->title }}</h1>
            <p class="mt-3 text-sm sm:text-base text-ink-muted max-w-2xl">
                Click any question below to expand clear answers about authenticity, crystal care, payments, shipping, and returns.
            </p>
        </div>
    </div>

    <div class="bg-cream-band py-14 sm:py-16" x-data="{ openFaq: '0-0' }">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            @foreach ($faqGroups as $groupIndex => $group)
                <section>
                    <h2 class="font-serif text-2xl sm:text-3xl font-medium text-celestial mb-5">
                        {{ $group['title'] }}
                    </h2>

                    <div class="divide-y divide-[#E3D9EA] border-y border-[#E3D9EA]">
                        @foreach ($group['items'] as $itemIndex => $item)
                            @php $key = $groupIndex . '-' . $itemIndex; @endphp
                            <div>
                                <button
                                    type="button"
                                    @click="openFaq = openFaq === '{{ $key }}' ? null : '{{ $key }}'"
                                    class="w-full py-5 flex items-center justify-between gap-4 text-left text-sm sm:text-base font-medium text-ink hover:text-[#5B3A62] transition"
                                >
                                    <span>{{ $item['q'] }}</span>
                                    <span class="text-lg text-[#5B3A62] shrink-0" x-text="openFaq === '{{ $key }}' ? '−' : '+'"></span>
                                </button>
                                <div x-show="openFaq === '{{ $key }}'" x-cloak class="pb-5 text-sm leading-relaxed text-ink-muted">
                                    {!! $item['a'] !!}
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endforeach

            <div class="rounded-3xl border border-ivory-deep bg-white p-8 text-center shadow-card">
                <h3 class="font-serif text-2xl font-medium text-celestial">Still have a question?</h3>
                <p class="mt-2 text-sm text-ink-muted">
                    Our team is available Monday to Saturday, 10:00 AM – 6:00 PM IST.
                </p>
                <div class="mt-6 flex flex-col sm:flex-row justify-center gap-3">
                    <a href="{{ route('contact') }}" class="btn-gold px-6 py-3 text-sm inline-flex items-center justify-center">
                        Contact Support
                    </a>
                    <a href="{{ route('shop') }}" class="rounded-full border border-[#E3D9EA] px-6 py-3 text-sm font-medium text-celestial hover:bg-ivory-soft transition inline-flex items-center justify-center">
                        Explore Collection
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
