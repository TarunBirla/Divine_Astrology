@extends('layouts.app')

@section('title', 'My Wishlist — Divine Astrology')

@section('content')
    <div class="bg-ivory-soft border-b border-ivory-deep py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-breadcrumb :items="[['label' => 'Wishlist']]" />
            <h1 class="mt-4 font-serif text-4xl font-semibold text-celestial">Saved Wishlist</h1>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        @if ($items->isNotEmpty())
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ($items as $product)
                    <div class="space-y-2">
                        <x-product-card :product="$product" />
                        <form method="POST" action="{{ route('wishlist.toggle') }}">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <button type="submit" class="text-xs text-ink-muted hover:text-red-600 w-full text-center">Remove from Wishlist</button>
                        </form>
                    </div>
                @endforeach
            </div>
        @else
            <x-empty-state icon="heart" title="Your wishlist is empty" message="Save crystals and jewelry you love for easy access later." actionLabel="Browse Shop" :actionUrl="route('shop')" />
        @endif
    </div>
@endsection
