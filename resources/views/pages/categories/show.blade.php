@extends('layouts.app')

@section('title', ($category->seo_title ?: "{$category->name} — Authentic Healing Crystals") . ' — Divine Aura')
@section('meta_description', $category->seo_description ?: ($category->description ?: "Shop ethically sourced {$category->name} crystals and spiritual creations at Divine Aura."))
@section('meta_keywords', "{$category->name}, healing crystals India, spiritual jewelry, Rudraksha, Divine Aura")

@section('content')
    <div class="bg-ivory-soft border-b border-ivory-deep py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-breadcrumb :items="[['label' => 'Categories', 'url' => route('categories.index')], ['label' => $category->name]]" />
            <h1 class="mt-4 font-serif text-4xl sm:text-5xl font-semibold text-celestial">{{ $category->name }}</h1>
            @if ($category->description)
                <p class="mt-3 max-w-2xl text-sm sm:text-base text-ink-muted">{{ $category->description }}</p>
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
            <x-empty-state icon="gem" title="No products in this category yet" message="Explore our full collection while new items are curated." actionLabel="Browse Shop" :actionUrl="route('shop')" />
        @endif
    </div>
@endsection
