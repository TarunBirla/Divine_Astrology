@extends('layouts.app')

@section('title', ($giftingCategory->seo_title ?: $giftingCategory->name) . ' — Divine Astrology')

@section('content')
    <div class="bg-ivory-soft border-b border-ivory-deep py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-breadcrumb :items="[['label' => 'Gifting', 'url' => route('gifting.index')], ['label' => $giftingCategory->name]]" />
            <h1 class="mt-4 font-serif text-4xl sm:text-5xl font-semibold text-celestial">{{ $giftingCategory->name }}</h1>
            @if ($giftingCategory->description)
                <p class="mt-3 max-w-2xl text-sm sm:text-base text-ink-muted">{{ $giftingCategory->description }}</p>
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
            <x-empty-state icon="gift" title="No gifts assigned to this collection yet" message="Explore our other gifting collections or request a bespoke hamper." actionLabel="All Gifting" :actionUrl="route('gifting.index')" />
        @endif
    </div>
@endsection
