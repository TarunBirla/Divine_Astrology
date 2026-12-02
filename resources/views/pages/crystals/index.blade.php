@extends('layouts.app')

@section('title', 'Crystal Collection & Guide — Divine Astrology')

@section('content')
    <div class="bg-ivory-soft border-b border-ivory-deep py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-breadcrumb :items="[['label' => 'Crystal Collection']]" />
            <div class="mt-4 flex flex-col lg:flex-row lg:items-end justify-between gap-6">
                <div>
                    <h1 class="font-serif text-4xl sm:text-5xl font-semibold text-celestial">Crystal Collection &amp; Guide</h1>
                    <p class="mt-3 max-w-2xl text-sm sm:text-base text-ink-muted">
                        Explore our {{ $crystals->count() }} natural crystals mapped by Chakra center and Five Elements (Space, Air, Fire, Water, Earth).
                    </p>
                </div>

                <form method="GET" action="{{ route('crystals.index') }}" class="flex items-center gap-2 w-full lg:w-auto">
                    @if (!empty($activeElement))
                        <input type="hidden" name="element" value="{{ $activeElement }}">
                    @endif
                    <input
                        type="text"
                        name="q"
                        value="{{ $searchQuery ?? '' }}"
                        placeholder="Search crystal, chakra, element..."
                        class="input-luxury !py-2 !text-xs w-full sm:w-64"
                    >
                    <button type="submit" class="btn-secondary !py-2 !px-4 text-xs shrink-0">Search</button>
                </form>
            </div>

            {{-- Element Filter Pills --}}
            <div class="mt-6 flex flex-wrap gap-2">
                <a
                    href="{{ route('crystals.index', $searchQuery ? ['q' => $searchQuery] : []) }}"
                    class="rounded-full px-4 py-1.5 text-xs font-semibold transition {{ empty($activeElement) ? 'bg-[#5B3A62] text-white shadow-sm' : 'bg-white text-ink border border-[#E6DCEB] hover:border-[#C8A46B]' }}"
                >
                    All Elements
                </a>
                @foreach (['Space', 'Air', 'Fire', 'Water', 'Earth', 'All'] as $el)
                    <a
                        href="{{ route('crystals.index', array_filter(['element' => $el, 'q' => $searchQuery ?? null])) }}"
                        class="rounded-full px-4 py-1.5 text-xs font-semibold transition {{ ($activeElement ?? '') === $el ? 'bg-[#5B3A62] text-white shadow-sm' : 'bg-white text-ink border border-[#E6DCEB] hover:border-[#C8A46B]' }}"
                    >
                        {{ $el === 'All' ? 'Universal (All)' : $el }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 space-y-16">
        @if ($crystals->isNotEmpty())
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6" data-reveal-stagger>
                @foreach ($crystals as $crystal)
                    <a href="{{ route('crystals.show', $crystal->slug) }}" class="card-luxury da-card-hover reveal p-7 flex flex-col justify-between group">
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <x-badge variant="gold">{{ $crystal->element ? $crystal->element . ' Element' : ($crystal->color ?? 'Natural Stone') }}</x-badge>
                                <span class="text-xs text-ink-subtle">{{ $crystal->products_count }} items</span>
                            </div>
                            <h2 class="mt-4 font-serif text-2xl font-semibold text-celestial group-hover:text-champagne-dark transition">{{ $crystal->name }}</h2>
                            @if ($crystal->chakra || $crystal->element || $crystal->origin)
                                <p class="mt-1.5 text-xs text-champagne-dark font-medium">
                                    {{ $crystal->chakra ? $crystal->chakra . ' Chakra' : '' }}
                                    {{ ($crystal->chakra && $crystal->element) ? ' • ' : '' }}
                                    {{ $crystal->element ? $crystal->element . ' Element' : '' }}
                                </p>
                            @endif
                            <p class="mt-3 text-sm text-ink-muted line-clamp-3">{{ $crystal->short_description }}</p>
                        </div>
                        <span class="mt-6 text-xs font-semibold uppercase tracking-widest text-celestial">Read &amp; Shop {{ $crystal->name }} &rarr;</span>
                    </a>
                @endforeach
            </div>

            {{-- Structured Crystal / Chakra / Element Reference Table --}}
            <section class="rounded-2xl border border-[#E6DCEB] bg-white p-6 sm:p-8 shadow-card">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
                    <div>
                        <span class="eyebrow-label">Quick Reference Chart</span>
                        <h2 class="mt-1 font-serif text-2xl sm:text-3xl font-medium text-ink">Crystal, Chakra &amp; Element Directory</h2>
                    </div>
                    <span class="text-xs text-ink-muted">{{ $crystals->count() }} Crystal(s) Listed</span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-lavender-band text-xs uppercase tracking-wider text-[#5B3A62] border-y border-[#E6DCEB]">
                            <tr>
                                <th class="px-4 py-3">Crystal</th>
                                <th class="px-4 py-3">Chakra</th>
                                <th class="px-4 py-3">Element</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#EFE8F5]">
                            @foreach ($crystals as $crystal)
                                <tr class="hover:bg-cream-band/60 transition">
                                    <td class="px-4 py-2.5 font-semibold text-celestial">
                                        <a href="{{ route('crystals.show', $crystal->slug) }}" class="hover:underline">{{ $crystal->name }}</a>
                                    </td>
                                    <td class="px-4 py-2.5 text-ink-muted">{{ $crystal->chakra ?: '—' }}</td>
                                    <td class="px-4 py-2.5 text-ink font-medium">{{ $crystal->element ?: '—' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
        @else
            <x-empty-state icon="hexagon" title="No matching crystals found" message="Try clearing the Element or search filter to see all crystals." actionLabel="Show All Crystals" :actionUrl="route('crystals.index')" />
        @endif
    </div>
@endsection
