@extends('layouts.app')

@section('title', ($crystal->seo_title ?: "{$crystal->name} Crystal Meaning, Chakra & Astrological Guide") . ' — Divine Aura')
@section('meta_description', $crystal->seo_description ?: ($crystal->short_description ?: "Explore {$crystal->name} natural crystal properties, Chakra ({$crystal->chakra}), Element ({$crystal->element}), Astrological link ({$crystal->planet_association}), and authentic {$crystal->name} bracelets & stones at Divine Aura."))
@section('meta_keywords', implode(', ', array_filter([
    $crystal->name . ' crystal',
    $crystal->name . ' benefits',
    $crystal->chakra ? $crystal->chakra . ' Chakra' : null,
    $crystal->element ? $crystal->element . ' Element' : null,
    $crystal->planet_association,
    'healing crystals astrology India',
    'Divine Aura',
])))

@push('meta')
    @php
        $crystalLd = [
            '@context' => 'https://schema.org',
            '@type' => 'DefinedTerm',
            'name' => $crystal->name . ' Crystal',
            'description' => $crystal->short_description ?: $crystal->traditional_associations,
            'inDefinedTermSet' => route('crystals.index'),
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($crystalLd, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
    <div class="bg-ivory-soft border-b border-ivory-deep py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-breadcrumb :items="[['label' => 'Crystals', 'url' => route('crystals.index')], ['label' => $crystal->name]]" />
            <div class="mt-6 grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <div class="lg:col-span-7">
                    <x-badge variant="gold">{{ $crystal->color ?? 'Natural Crystal' }}</x-badge>
                    <h1 class="mt-3 font-serif text-4xl sm:text-5xl font-semibold text-celestial">{{ $crystal->name }}</h1>
                    <p class="mt-4 text-base text-ink-muted leading-relaxed">{{ $crystal->short_description }}</p>
                    @if ($crystal->description)
                        <div class="mt-4 text-sm text-ink leading-relaxed prose max-w-none">{!! $crystal->description !!}</div>
                    @endif
                </div>
                <div class="lg:col-span-5 rounded-2xl border border-ivory-deep bg-white p-6 shadow-card space-y-3 text-sm">
                    <h2 class="font-serif text-xl font-semibold text-celestial pb-2 border-b border-ivory-deep">Traditional Crystal Profile</h2>
                    @if ($crystal->color)
                        <div class="flex justify-between gap-4"><span class="text-ink-muted">Color</span><span class="font-medium text-celestial">{{ $crystal->color }}</span></div>
                    @endif
                    @if ($crystal->chakra)
                        <div class="flex justify-between gap-4"><span class="text-ink-muted">Traditional Chakra</span><span class="font-medium text-celestial">{{ $crystal->chakra }}</span></div>
                    @endif
                    @if ($crystal->element)
                        <div class="flex justify-between gap-4"><span class="text-ink-muted">Element</span><span class="font-medium text-celestial">{{ $crystal->element }}</span></div>
                    @endif
                    @if ($crystal->planet_association)
                        <div class="flex justify-between gap-4"><span class="text-ink-muted">Astrological Link</span><span class="font-medium text-celestial">{{ $crystal->planet_association }}</span></div>
                    @endif
                    @if ($crystal->origin)
                        <div class="flex justify-between gap-4"><span class="text-ink-muted">Notable Origin</span><span class="font-medium text-celestial">{{ $crystal->origin }}</span></div>
                    @endif
                    @if ($crystal->traditional_associations)
                        <p class="pt-3 border-t border-ivory-deep text-xs text-ink-muted leading-relaxed">
                            <strong>Traditional Beliefs:</strong> {{ $crystal->traditional_associations }}
                        </p>
                    @endif
                    <p class="text-[11px] text-ink-subtle italic">
                        Presented as traditional spiritual &amp; cultural beliefs, not medical advice.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <h2 class="font-serif text-3xl font-semibold text-celestial mb-8">Crafted with {{ $crystal->name }}</h2>

        @if ($products->isNotEmpty())
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ($products as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>
            <x-pagination :paginator="$products" />
        @else
            <x-empty-state icon="gem" title="No products linked yet" message="Check back soon for pieces crafted with {{ $crystal->name }}." actionLabel="Shop All" :actionUrl="route('shop')" />
        @endif

        @if ($relatedCrystals->isNotEmpty())
            <div class="mt-16 pt-12 border-t border-ivory-deep">
                <h2 class="font-serif text-2xl font-semibold text-celestial mb-6">Explore Other Crystals</h2>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                    @foreach ($relatedCrystals as $rel)
                        <a href="{{ route('crystals.show', $rel->slug) }}" class="card-luxury p-5 hover:border-champagne transition">
                            <h3 class="font-serif text-xl font-semibold text-celestial">{{ $rel->name }}</h3>
                            <p class="mt-1 text-xs text-ink-muted line-clamp-2">{{ $rel->short_description }}</p>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
@endsection
