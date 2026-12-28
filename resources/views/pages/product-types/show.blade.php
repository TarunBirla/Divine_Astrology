@extends('layouts.app')

@section('title', "{$productType->name} — Crystal ऊर्जा")
@section('meta_description', $productType->description ?: "Shop authentic {$productType->name} crafted with natural healing crystals at Crystal ऊर्जा.")

@section('content')
    <div class="bg-ivory-soft border-b border-ivory-deep py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-breadcrumb :items="[['label' => 'Product Types', 'url' => route('product-types.index')], ['label' => $productType->name]]" />
            <h1 class="mt-4 font-serif text-4xl sm:text-5xl font-semibold text-celestial">{{ $productType->name }}</h1>
            @if ($productType->description)
                <p class="mt-3 max-w-2xl text-sm sm:text-base text-ink-muted">{{ $productType->description }}</p>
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
            <x-empty-state icon="gem" title="No products in this type yet" message="Assign products to this Product Type in Admin or explore our full catalog." actionLabel="Browse Shop" :actionUrl="route('shop')" />
        @endif
    </div>
@endsection
