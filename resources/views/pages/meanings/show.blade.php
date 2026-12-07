@extends('layouts.app')

@section('title', ($meaning->seo_title ?: "{$meaning->name} Crystals & Astrology Remedies") . ' — Divine Aura')
@section('meta_description', $meaning->seo_description ?: ($meaning->description ?: ($meaning->tagline ?: "Discover natural crystals for {$meaning->name} at Divine Aura.")))
@section('meta_keywords', "{$meaning->name} crystals, intention crystals, astrology crystals India, Divine Aura")

@section('content')
    <div class="bg-ivory-soft border-b border-ivory-deep py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-breadcrumb :items="[['label' => 'Shop by Meaning', 'url' => route('meanings.index')], ['label' => $meaning->name]]" />
            <h1 class="mt-4 font-serif text-4xl sm:text-5xl font-semibold text-celestial">{{ $meaning->name }}</h1>
            @if ($meaning->tagline || $meaning->description)
                <p class="mt-3 max-w-2xl text-sm sm:text-base text-ink-muted">{{ $meaning->description ?: $meaning->tagline }}</p>
            @endif
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        @if ($products->isNotEmpty())
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ($products as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>
            <x-pagination :paginator="$products" />
        @else
            <x-empty-state icon="sparkles" title="No products linked to this intention yet" message="Browse our full catalog to explore more sacred stones." actionLabel="Shop All" :actionUrl="route('shop')" />
        @endif
    </div>
@endsection
