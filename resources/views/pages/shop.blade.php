@extends('layouts.app')

@section('title', 'Shop All Natural Healing Crystals, Bracelets & Rudraksha — Divine Aura')
@section('meta_description', 'Browse our full collection of natural healing crystals, 50gm/100gm crystal tumbles, Rudraksha beads, Pyrite, Amethyst, and Rose Quartz at Divine Aura.')
@section('meta_keywords', 'buy healing crystals online India, crystal tumbles 50gm 100gm, Pyrite bracelet price, Rose Quartz bracelet, Amethyst, Selenite, Rudraksha mala, Divine Aura shop')

@section('content')
    <div class="bg-ivory-soft border-b border-ivory-deep py-10" x-data="{ mobileFiltersOpen: false }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-breadcrumb :items="[['label' => 'Shop All']]" />
            <div class="mt-4 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                <div>
                    <h1 class="font-serif text-3xl sm:text-5xl font-semibold text-celestial">Sacred Shop</h1>
                    <p class="mt-2 text-sm text-ink-muted">Showing {{ $products->total() }} ethically curated pieces</p>
                </div>

                <div class="flex items-center gap-3">
                    <button
                        type="button"
                        @click="mobileFiltersOpen = true"
                        class="lg:hidden btn-secondary !py-2 !px-4"
                    >
                        <i data-lucide="menu" class="w-4 h-4"></i>
                        Filters
                    </button>

                    <form method="GET" action="{{ route('shop') }}" class="flex items-center gap-2">
                        @foreach (request()->except('sort', 'page') as $key => $val)
                            @if (is_scalar($val) && $val !== '')
                                <input type="hidden" name="{{ $key }}" value="{{ $val }}">
                            @endif
                        @endforeach
                        <select name="sort" onchange="this.form.submit()" class="input-luxury !py-2 text-xs">
                            <option value="latest" @selected($sort === 'latest')>Sort: Latest</option>
                            <option value="popular" @selected($sort === 'popular')>Sort: Popular</option>
                            <option value="price_asc" @selected($sort === 'price_asc')>Price: Low to High</option>
                            <option value="price_desc" @selected($sort === 'price_desc')>Price: High to Low</option>
                            <option value="name_asc" @selected($sort === 'name_asc')>Name: A to Z</option>
                        </select>
                    </form>
                </div>
            </div>
        </div>

        {{-- Mobile Filter Drawer --}}
        <div x-show="mobileFiltersOpen" x-cloak class="fixed inset-0 z-50 lg:hidden">
            <div class="fixed inset-0 bg-ink/40 backdrop-blur-sm" @click="mobileFiltersOpen = false"></div>
            <div class="fixed inset-y-0 left-0 w-80 max-w-[85vw] bg-ivory p-6 overflow-y-auto shadow-2xl">
                <div class="flex items-center justify-between pb-4 border-b border-ivory-deep mb-5">
                    <h2 class="font-serif text-xl font-semibold text-celestial">Filter Products</h2>
                    <button type="button" @click="mobileFiltersOpen = false" class="p-1.5 rounded-lg hover:bg-ivory-soft">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>
                @include('pages.partials.shop-filters')
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            {{-- Desktop Sidebar --}}
            <aside class="hidden lg:block lg:col-span-3 rounded-2xl border border-ivory-deep bg-white p-6 shadow-card">
                @include('pages.partials.shop-filters')
            </aside>

            {{-- Product Grid --}}
            <div class="lg:col-span-9">
                @if ($products->isNotEmpty())
                    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">
                        @foreach ($products as $product)
                            <x-product-card :product="$product" />
                        @endforeach
                    </div>
                    <x-pagination :paginator="$products" />
                @else
                    <x-empty-state
                        icon="search"
                        title="No matching crystals found"
                        message="Try clearing a filter or searching for another crystal, category, or intention."
                        actionLabel="Reset All Filters"
                        :actionUrl="route('shop')"
                    />
                @endif
            </div>
        </div>
    </div>
@endsection
