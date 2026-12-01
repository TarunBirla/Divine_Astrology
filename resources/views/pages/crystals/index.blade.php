@extends('layouts.app')

@section('title', 'Crystal Collection & Guide — Divine Astrology')

@section('content')
    <div class="bg-ivory-soft border-b border-ivory-deep py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-breadcrumb :items="[['label' => 'Crystal Collection']]" />
            <h1 class="mt-4 font-serif text-4xl sm:text-5xl font-semibold text-celestial">Crystal Collection &amp; Guide</h1>
            <p class="mt-3 max-w-2xl text-sm sm:text-base text-ink-muted">
                Learn about the colors, origins, and traditional associations of each natural crystal and explore handcrafted pieces made with them.
            </p>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        @if ($crystals->isNotEmpty())
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6" data-reveal-stagger>
                @foreach ($crystals as $crystal)
                    <a href="{{ route('crystals.show', $crystal->slug) }}" class="card-luxury da-card-hover reveal p-7 flex flex-col justify-between group">
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <x-badge variant="gold">{{ $crystal->color ?? 'Natural Stone' }}</x-badge>
                                <span class="text-xs text-ink-subtle">{{ $crystal->products_count }} items</span>
                            </div>
                            <h2 class="mt-4 font-serif text-2xl font-semibold text-celestial group-hover:text-champagne-dark transition">{{ $crystal->name }}</h2>
                            @if ($crystal->chakra || $crystal->origin)
                                <p class="mt-1 text-xs text-champagne-dark">
                                    {{ $crystal->chakra ? $crystal->chakra . ' Chakra' : '' }}
                                    {{ ($crystal->chakra && $crystal->origin) ? ' • ' : '' }}
                                    {{ $crystal->origin }}
                                </p>
                            @endif
                            <p class="mt-3 text-sm text-ink-muted line-clamp-3">{{ $crystal->short_description }}</p>
                        </div>
                        <span class="mt-6 text-xs font-semibold uppercase tracking-widest text-celestial">Read &amp; Shop {{ $crystal->name }} &rarr;</span>
                    </a>
                @endforeach
            </div>
        @else
            <x-empty-state icon="hexagon" title="Crystal guide is being prepared" message="Crystal profiles will appear here once added." />
        @endif
    </div>
@endsection
