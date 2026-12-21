@extends('layouts.app')

@section('title', ($blog->seo_title ?: $blog->title) . ' — Crystal ऊर्जा')
@section('meta_description', $blog->seo_description ?: $blog->excerpt)
@section('meta_keywords', "{$blog->title}, {$blog->category}, crystal healing blog, Lal Kitab astrology, Crystal ऊर्जा")
@section('og_type', 'article')
@if ($blog->featured_image)
    @section('og_image', asset('storage/' . $blog->featured_image))
@endif

@push('meta')
    @php
        $articleLd = [
            '@context' => 'https://schema.org',
            '@type' => 'Article',
            'headline' => $blog->title,
            'description' => $blog->seo_description ?: $blog->excerpt,
            'datePublished' => ($blog->published_at ?? $blog->created_at)?->toAtomString(),
            'dateModified' => $blog->updated_at?->toAtomString(),
            'publisher' => ['@type' => 'Organization', 'name' => 'Crystal ऊर्जा'],
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($articleLd, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
    <article class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <x-breadcrumb :items="[['label' => 'Journal', 'url' => route('blog.index')], ['label' => $blog->title]]" />

        <header class="mt-6">
            <x-badge variant="gold">{{ $blog->category ?: 'Journal' }}</x-badge>
            <h1 class="mt-4 font-serif text-4xl sm:text-5xl font-semibold text-celestial leading-tight">{{ $blog->title }}</h1>
            <p class="mt-3 text-xs text-ink-muted">
                {{ $blog->published_at?->format('d M Y') ?? $blog->created_at->format('d M Y') }} &bull; {{ $blog->read_time_minutes }} min read
            </p>
        </header>

        @if ($blog->featured_image)
            <div class="mt-8 aspect-[16/9] rounded-3xl overflow-hidden border border-ivory-deep">
                <img src="{{ asset('storage/' . $blog->featured_image) }}" width="960" height="540" alt="{{ $blog->title }}" class="h-full w-full object-cover">
            </div>
        @endif

        <div class="mt-8 rounded-3xl border border-ivory-deep bg-white p-8 sm:p-12 shadow-card prose prose-stone max-w-none">
            {!! $blog->content !!}
        </div>

        @if ($related->isNotEmpty())
            <section class="mt-16 pt-12 border-t border-ivory-deep">
                <h2 class="font-serif text-2xl font-semibold text-celestial mb-6">More from the Journal</h2>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                    @foreach ($related as $rel)
                        <a href="{{ route('blog.show', $rel->slug) }}" class="card-luxury p-5">
                            <span class="text-[11px] uppercase tracking-wider text-champagne-dark">{{ $rel->category ?: 'Journal' }}</span>
                            <h3 class="mt-1 font-serif text-xl font-semibold text-celestial">{{ $rel->title }}</h3>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif
    </article>
@endsection
