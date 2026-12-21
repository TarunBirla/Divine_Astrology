@extends('layouts.app')

@section('title', 'Spiritual & Corporate Gifting — Crystal ऊर्जा')

@section('content')
    <div class="bg-ivory-soft border-b border-ivory-deep py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-breadcrumb :items="[['label' => 'Gifting']]" />
            <h1 class="mt-4 font-serif text-4xl sm:text-5xl font-semibold text-celestial">Crystal Bracelets &amp; Tumbles Gifting</h1>
            <p class="mt-3 max-w-2xl text-sm sm:text-base text-ink-muted">
                Curated gifting featuring only natural crystal bracelets and energized crystal tumbles—ready for birthdays, milestones, festivals, and corporate hampers.
            </p>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 space-y-16">
        @if ($giftingCategories->isNotEmpty())
            <section>
                <h2 class="font-serif text-3xl font-semibold text-celestial mb-6">Shop by Occasion</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6" data-reveal-stagger>
                    @foreach ($giftingCategories as $gift)
                        <a href="{{ route('gifting.show', $gift->slug) }}" class="card-luxury da-card-hover reveal p-6 flex flex-col justify-between group">
                            <div>
                                <x-badge variant="gold">{{ $gift->occasion ?? 'Gifting' }}</x-badge>
                                <h3 class="mt-3 font-serif text-2xl font-semibold text-celestial group-hover:text-champagne-dark transition">{{ $gift->name }}</h3>
                                <p class="mt-2 text-sm text-ink-muted">{{ $gift->description }}</p>
                            </div>
                            <span class="mt-5 text-xs font-semibold text-celestial">Explore ({{ $gift->products_count }}) &rarr;</span>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif

        @if ($featuredGifts->isNotEmpty())
            <section>
                <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-6">
                    <div>
                        <h2 class="font-serif text-3xl font-semibold text-celestial">Crystal Bracelets &amp; Tumbles</h2>
                        <p class="mt-1 text-sm text-ink-muted">Hand-selected crystal bracelets and natural tumble packs crafted for gifting.</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <a href="{{ route('gifting.index') }}" class="px-3.5 py-2 rounded-full text-xs font-semibold border transition {{ ($giftType ?? 'all') === 'all' ? 'bg-celestial text-white border-celestial' : 'bg-white text-ink border-ivory-deep hover:border-champagne' }}">
                            All Gifts
                        </a>
                        <a href="{{ route('gifting.index', ['type' => 'bracelets']) }}" class="px-3.5 py-2 rounded-full text-xs font-semibold border transition {{ ($giftType ?? 'all') === 'bracelets' ? 'bg-celestial text-white border-celestial' : 'bg-white text-ink border-ivory-deep hover:border-champagne' }}">
                            Crystal Bracelets
                        </a>
                        <a href="{{ route('gifting.index', ['type' => 'tumbles']) }}" class="px-3.5 py-2 rounded-full text-xs font-semibold border transition {{ ($giftType ?? 'all') === 'tumbles' ? 'bg-celestial text-white border-celestial' : 'bg-white text-ink border-ivory-deep hover:border-champagne' }}">
                            Crystal Tumbles
                        </a>
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6" data-reveal-stagger>
                    @foreach ($featuredGifts as $product)
                        <x-product-card :product="$product" />
                    @endforeach
                </div>
            </section>
        @endif

        {{-- Bulk & Corporate Gifting Enquiry Form --}}
        <section id="bulk-enquiry" class="rounded-3xl border border-ivory-deep bg-white p-8 sm:p-12 shadow-luxury">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
                <div class="lg:col-span-5">
                    <x-badge variant="sage">Corporate &amp; Events</x-badge>
                    <h2 class="mt-3 font-serif text-3xl font-semibold text-celestial">Bulk &amp; Bespoke Gifting Enquiry</h2>
                    <p class="mt-3 text-sm leading-relaxed text-ink-muted">
                        Planning Diwali hampers, wedding favors, or executive welcome kits? Share your quantity and budget—our team crafts custom-branded crystal boxes.
                    </p>
                </div>
                <div class="lg:col-span-7">
                    @if ($errors->any())
                        <div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('gifting.enquiry') }}" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @csrf
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Full Name *</label>
                            <input type="text" name="name" value="{{ old('name') }}" required class="input-luxury">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Company / Organization</label>
                            <input type="text" name="company_name" value="{{ old('company_name') }}" class="input-luxury">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Email *</label>
                            <input type="email" name="email" value="{{ old('email') }}" required class="input-luxury">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Mobile Number *</label>
                            <input type="text" name="phone" value="{{ old('phone') }}" required class="input-luxury">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Estimated Quantity *</label>
                            <input type="number" name="quantity" value="{{ old('quantity', 25) }}" min="5" required class="input-luxury">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Budget Range</label>
                            <input type="text" name="budget" value="{{ old('budget') }}" placeholder="e.g., ₹1,000 – ₹2,500 per box" class="input-luxury">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Requirements / Occasion *</label>
                            <textarea name="message" rows="3" required class="input-luxury">{{ old('message') }}</textarea>
                        </div>
                        <div class="sm:col-span-2">
                            <button type="submit" class="btn-primary btn-shimmer">Submit Bulk Gifting Enquiry</button>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </div>
@endsection
