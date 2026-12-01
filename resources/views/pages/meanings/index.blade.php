@extends('layouts.app')

@section('title', 'Shop by Meaning — Divine Astrology')

@section('content')
    <div class="bg-ivory-soft border-b border-ivory-deep py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-breadcrumb :items="[['label' => 'Shop by Meaning']]" />
            <h1 class="mt-4 font-serif text-4xl sm:text-5xl font-semibold text-celestial">Shop by Meaning &amp; Intention</h1>
            <p class="mt-3 max-w-2xl text-sm sm:text-base text-ink-muted">
                Choose pieces aligned with your personal intentions—whether seeking calm, clarity, abundance, protection, or heart-centered harmony.
            </p>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        @if ($meanings->isNotEmpty())
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6" data-reveal-stagger>
                @foreach ($meanings as $meaning)
                    <a href="{{ route('meanings.show', $meaning->slug) }}" class="card-luxury da-card-hover reveal p-7 flex flex-col justify-between group">
                        <div>
                            <div class="flex items-center justify-between">
                                <div class="icon-hover-pop h-12 w-12 rounded-full bg-sage/60 flex items-center justify-center text-celestial group-hover:bg-celestial group-hover:text-white transition">
                                    <i data-lucide="sparkles" class="w-5 h-5"></i>
                                </div>
                                <x-badge variant="neutral">{{ $meaning->products_count }} items</x-badge>
                            </div>
                            <h2 class="mt-5 font-serif text-2xl font-semibold text-celestial group-hover:text-champagne-dark transition">{{ $meaning->name }}</h2>
                            @if ($meaning->tagline)
                                <p class="mt-2 text-sm text-ink-muted">{{ $meaning->tagline }}</p>
                            @endif
                        </div>
                        <span class="mt-6 text-xs font-semibold uppercase tracking-widest text-champagne-dark">Explore Intention &rarr;</span>
                    </a>
                @endforeach
            </div>
        @else
            <x-empty-state icon="sparkles" title="No meanings published yet" message="Intention collections will appear here once configured." />
        @endif
    </div>
@endsection
