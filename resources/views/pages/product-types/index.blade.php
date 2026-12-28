@extends('layouts.app')

@section('title', 'Product Types — Crystal ऊर्जा')
@section('meta_description', 'Browse natural healing Crystals Bracelets, Crystal Trees, Rudraksh & Rudraksh Bracelets, and Crystal Stones at Crystal ऊर्जा.')

@section('content')
    <div class="bg-ivory-soft border-b border-ivory-deep py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-breadcrumb :items="[['label' => 'Product Types']]" />
            <h1 class="mt-4 font-serif text-4xl sm:text-5xl font-semibold text-celestial">Product Types</h1>
            <p class="mt-3 max-w-2xl text-sm sm:text-base text-ink-muted">
                Explore our signature Crystal Bracelets, handcrafted Crystal Trees, sacred Rudraksha beads &amp; bracelets, and natural Crystal Stones.
            </p>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        @if ($productTypes->isNotEmpty())
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ($productTypes as $productType)
                    <a href="{{ route('product-types.show', $productType->slug) }}" class="card-luxury overflow-hidden flex flex-col justify-between group">
                        <div class="aspect-square bg-ivory-soft overflow-hidden">
                            @if ($productType->image_url)
                                <img
                                    src="{{ $productType->image_url }}"
                                    alt="{{ $productType->name }}"
                                    width="480"
                                    height="480"
                                    loading="lazy"
                                    class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                                >
                            @else
                                <div class="h-full w-full flex items-center justify-center text-champagne-dark">
                                    <i data-lucide="gem" class="w-10 h-10"></i>
                                </div>
                            @endif
                        </div>
                        <div class="p-5 flex-1 flex flex-col justify-between">
                            <div>
                                <h2 class="font-serif text-xl font-semibold text-celestial group-hover:text-champagne-dark transition">
                                    {{ $productType->name }}
                                </h2>
                                @if ($productType->description)
                                    <p class="mt-1.5 text-xs text-ink-muted line-clamp-2">{{ $productType->description }}</p>
                                @endif
                            </div>
                            <p class="mt-3 text-xs font-semibold text-champagne-dark">
                                {{ $productType->products_count }} {{ Str::plural('Product', $productType->products_count) }} &rarr;
                            </p>
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <x-empty-state icon="gem" title="No product types available" message="Product types will appear once configured by the administrator." />
        @endif
    </div>
@endsection
