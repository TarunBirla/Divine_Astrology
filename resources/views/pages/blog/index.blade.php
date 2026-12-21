@extends('layouts.app')

@section('title', 'Spiritual Journal & Crystal Guides — Crystal ऊर्जा')
@section('meta_description', 'Read Crystal ऊर्जा guides on healing crystal care, Vedic Rudraksha traditions, and mindful daily rituals for harmony and balance.')

@section('content')
    <div class="bg-ivory-soft border-b border-ivory-deep py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-breadcrumb :items="[['label' => 'Journal']]" />
            <h1 class="mt-4 font-serif text-4xl sm:text-5xl font-semibold text-celestial">Divine Journal</h1>
            <p class="mt-3 max-w-2xl text-sm sm:text-base text-ink-muted">
                Thoughtful articles on crystal care, Vedic traditions, and mindful rituals for your home.
            </p>
            @if ($categories->isNotEmpty())
                <div class="mt-6 flex flex-wrap gap-2">
                    <a href="{{ route('blog.index') }}" class="rounded-full px-4 py-1.5 text-xs font-semibold {{ !request('category') ? 'bg-celestial text-white' : 'bg-white text-ink border border-ivory-deep' }}">All</a>
                    @foreach ($categories as $cat)
                        <a href="{{ route('blog.index', ['category' => $cat]) }}" class="rounded-full px-4 py-1.5 text-xs font-semibold {{ request('category') === $cat ? 'bg-celestial text-white' : 'bg-white text-ink border border-ivory-deep' }}">{{ $cat }}</a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        @if ($blogs->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8" data-reveal-stagger>
                @foreach ($blogs as $blog)
                    <a href="{{ route('blog.show', $blog->slug) }}" class="card-luxury da-card-hover reveal overflow-hidden flex flex-col justify-between group">
                        <div>
                            <div class="aspect-[16/10] bg-ivory-soft overflow-hidden">
                                @if ($blog->featured_image)
                                    <img src="{{ asset('storage/' . $blog->featured_image) }}" width="480" height="300" loading="lazy" alt="{{ $blog->title }}" class="h-full w-full object-cover da-card-img">
                                @else
                                    <div class="icon-hover-pop h-full w-full flex items-center justify-center text-champagne-dark">
                                        <i data-lucide="file-text" class="w-8 h-8"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="p-6">
                                <span class="text-[11px] font-semibold uppercase tracking-widest text-champagne-dark">
                                    {{ $blog->category ?: 'Journal' }} &bull; {{ $blog->read_time_minutes }} min read
                                </span>
                                <h2 class="mt-2 font-serif text-2xl font-semibold text-celestial group-hover:text-champagne-dark transition">{{ $blog->title }}</h2>
                                @if ($blog->excerpt)
                                    <p class="mt-2 text-sm text-ink-muted line-clamp-3">{{ $blog->excerpt }}</p>
                                @endif
                            </div>
                        </div>
                        <div class="px-6 pb-6 text-xs font-semibold text-celestial">Read Article &rarr;</div>
                    </a>
                @endforeach
            </div>
            <x-pagination :paginator="$blogs" />
        @else
            <x-empty-state icon="file-text" title="No articles published yet" message="Spiritual guides and crystal articles will appear here soon." />
        @endif
    </div>
@endsection
