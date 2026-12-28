@extends('layouts.app')

@section('title', 'Shop by Category — Crystal ऊर्जा')

@section('content')
    <div class="bg-ivory-soft border-b border-ivory-deep py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-breadcrumb :items="[['label' => 'Shop by Category']]" />
            <h1 class="mt-4 font-serif text-4xl sm:text-5xl font-semibold text-celestial">Shop by Category</h1>
            <p class="mt-3 max-w-2xl text-sm sm:text-base text-ink-muted">
                Browse our 6 dedicated wellness categories — featuring crystal bracelets, crystal trees, Rudraksha beads, and natural weight-based stones.
            </p>
        </div>
    </div>

    @php
        $productTypeSlugs = ['crystals-bracelets', 'crystal-trees', 'rudraksh-bracelets', 'crystal-stones'];
        $productTypes = $categories->filter(fn ($c) => in_array($c->slug, $productTypeSlugs, true));
        $byCategories = $categories->reject(fn ($c) => in_array($c->slug, $productTypeSlugs, true));
    @endphp

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 space-y-14">
        @if ($productTypes->isNotEmpty())
            <section>
                <div class="mb-6">
                    <span class="eyebrow-label">Collection Forms</span>
                    <h2 class="mt-1 font-serif text-3xl font-semibold text-celestial">Product Types</h2>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach ($productTypes as $category)
                        <div class="card-luxury overflow-hidden flex flex-col justify-between">
                            <x-category-card :category="$category" />
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        @if ($byCategories->isNotEmpty())
            <section>
                <div class="mb-6">
                    <span class="eyebrow-label">Intention &amp; Purpose</span>
                    <h2 class="mt-1 font-serif text-3xl font-semibold text-celestial">By Category</h2>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach ($byCategories as $category)
                        <div class="card-luxury overflow-hidden flex flex-col justify-between">
                            <x-category-card :category="$category" />
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        @if ($categories->isEmpty())
            <x-empty-state icon="gem" title="No categories available" message="Categories will appear once added by the administrator." />
        @endif
    </div>
@endsection
