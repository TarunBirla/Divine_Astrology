@extends('layouts.app')

@section('title', 'Shop by Category — Divine Astrology')

@section('content')
    <div class="bg-ivory-soft border-b border-ivory-deep py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-breadcrumb :items="[['label' => 'Shop by Category']]" />
            <h1 class="mt-4 font-serif text-4xl sm:text-5xl font-semibold text-celestial">Shop by Category</h1>
            <p class="mt-3 max-w-2xl text-sm sm:text-base text-ink-muted">
                Browse crystal bracelets, authentic Rudraksha, pendants, raw stones, clusters, and sacred altar essentials.
            </p>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        @if ($categories->isNotEmpty())
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach ($categories as $category)
                    <div class="card-luxury overflow-hidden flex flex-col justify-between">
                        <div>
                            <x-category-card :category="$category" />
                        </div>
                        @if ($category->children->isNotEmpty())
                            <div class="px-5 pb-5 pt-2 flex flex-wrap gap-2">
                                @foreach ($category->children as $child)
                                    <a href="{{ route('categories.show', $child->slug) }}" class="rounded-full bg-ivory-soft px-3 py-1 text-xs font-medium text-celestial hover:bg-sage transition">
                                        {{ $child->name }}
                                    </a>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @else
            <x-empty-state icon="gem" title="No categories available" message="Categories will appear once added by the administrator." />
        @endif
    </div>
@endsection
