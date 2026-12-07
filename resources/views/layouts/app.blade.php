<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Divine Aura — Authentic Crystals, Rudraksha & Spiritual Luxury')</title>
    <meta name="description" content="@yield('meta_description', 'Discover ethically sourced healing crystals, Rudraksha, crystal bracelets, spiritual jewelry, and thoughtful gifting at Divine Aura.')">
    <link rel="canonical" href="@yield('canonical', url()->current())">
    <meta property="og:site_name" content="Divine Aura">
    <meta property="og:title" content="@yield('title', 'Divine Aura — Authentic Crystals, Rudraksha & Spiritual Luxury')">
    <meta property="og:description" content="@yield('meta_description', 'Discover ethically sourced healing crystals, Rudraksha, crystal bracelets, spiritual jewelry, and thoughtful gifting at Divine Aura.')">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta name="theme-color" content="#4A2852">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="Divine Aura">
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/icons/icon-192.png') }}">
    <link rel="icon" type="image/png" href="{{ asset('images/newlogo.png') }}">
    @stack('meta')

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,600&family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/theme.css') }}?v=11">
    <link rel="stylesheet" href="{{ asset('css/animations.css') }}?v=3">
    <script src="{{ asset('js/lucide.min.js') }}" defer></script>
    <script src="{{ asset('js/app.js') }}" defer></script>
    <script src="{{ asset('js/pwa.js') }}?v=1" defer></script>
    <script src="{{ asset('js/assistant.js') }}?v=3" defer></script>
    <script src="{{ asset('js/animations.js') }}?v=3" defer></script>
    <script src="{{ asset('js/alpine.min.js') }}" defer></script>
    @stack('styles')
</head>
<body class="min-h-screen flex flex-col bg-white text-ink" x-data="storefrontShell()">
    {{-- Branded Website Page Loader --}}
    <div id="da-page-loader" class="site-preloader" aria-hidden="true">
        <div class="text-center px-6">
            <div class="preloader-orbit">
                <div class="preloader-ring-outer"></div>
                <div class="preloader-ring-inner"></div>
                <div class="preloader-logo-wrap !rounded-2xl !w-24 !h-16 !p-1.5 bg-white/95">
                    <img src="{{ asset('images/newlogo.png') }}" alt="Divine Aura Logo" class="h-full w-full object-contain">
                </div>
            </div>
            <p class="mt-4 font-serif text-2xl sm:text-3xl font-semibold tracking-tight text-[#4A2852]">Divine Aura</p>
            <p class="mt-1 text-[10px] font-semibold uppercase tracking-[0.22em] text-[#A68249]">Wear Your Energy</p>
            <div class="preloader-bar-track">
                <div class="preloader-bar-fill"></div>
            </div>
        </div>
    </div>

    <div class="scroll-progress-bar" aria-hidden="true"></div>

    {{-- Announcement Bar --}}
    <div style="background-color: #4A2852;" class="text-white text-xs tracking-wide">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-2 flex items-center justify-center">
            <p class="truncate text-center font-medium">
                {{ $announcement ?? 'Complimentary Pan-India Shipping on Orders Above ₹1,499 • Energized & Ethically Sourced Crystals' }}
            </p>
        </div>
    </div>

    {{-- Main Sticky Header --}}
    <header class="site-navbar sticky top-0 z-40 border-b border-ivory-deep/80 bg-white/95 backdrop-blur-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
            <div class="flex h-16 lg:h-20 items-center justify-between gap-2 xl:gap-3">
                {{-- Mobile Menu Button --}}
                <button
                    type="button"
                    @click="mobileMenuOpen = true"
                    class="lg:hidden inline-flex items-center justify-center rounded-xl p-2 text-celestial hover:bg-ivory-soft"
                    aria-label="Open menu"
                >
                    <i data-lucide="menu" class="w-6 h-6"></i>
                </button>

                {{-- Brand Logo --}}
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 group shrink-0">
                    <img src="{{ asset('images/newlogo.png') }}" alt="Divine Aura — Wear Your Energy" class="h-11 sm:h-12 w-auto max-w-[180px] object-contain">
                </a>

                {{-- Desktop Navigation (Dynamic Database Mega-Menus + Static Sanctuary Links) --}}
                @php
                    $aboutDropdownActive = request()->routeIs('pages.about')
                        || request()->routeIs('gallery.*')
                        || request()->routeIs('certificates.*')
                        || request()->routeIs('contact*')
                        || request()->routeIs('pages.faq');
                    $dynamicMenus = $headerMenus ?? collect();
                @endphp
                <nav class="site-desktop-nav" aria-label="Primary navigation">
                    <a href="{{ route('home') }}" class="nav-link-underline hover:text-celestial transition {{ request()->routeIs('home') ? 'text-celestial font-semibold is-active' : '' }}">Home</a>

                    <div
                        class="nav-dropdown-wrap"
                        x-data="{ open: false }"
                        @mouseenter="open = true"
                        @mouseleave="open = false"
                        @keydown.escape.window="open = false"
                    >
                        <a
                            href="{{ route('pages.about') }}"
                            @focus="open = true"
                            class="nav-link-underline inline-flex items-center gap-0.5 hover:text-celestial transition {{ $aboutDropdownActive ? 'text-celestial font-semibold is-active' : '' }}"
                            aria-haspopup="true"
                            :aria-expanded="open.toString()"
                        >
                            <span>About Us</span>
                            <button type="button" @click.prevent.stop="open = !open" class="nav-trigger-btn opacity-70" aria-label="Toggle About Us menu">
                                <svg class="w-3 h-3" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" /></svg>
                            </button>
                        </a>

                        <div
                            x-show="open"
                            x-cloak
                            x-transition:enter="transition ease-out duration-150"
                            x-transition:enter-start="opacity-0 translate-y-1"
                            x-transition:enter-end="opacity-100 translate-y-0"
                            x-transition:leave="transition ease-in duration-100"
                            x-transition:leave-start="opacity-100 translate-y-0"
                            x-transition:leave-end="opacity-0 translate-y-1"
                            class="nav-dropdown-panel"
                        >
                            <div class="nav-dropdown-card">
                                <a href="{{ route('pages.about') }}" class="nav-dropdown-item {{ request()->routeIs('pages.about') ? 'is-active' : '' }}">
                                    <i data-lucide="sparkles" class="w-4 h-4 text-[#C8A46B]"></i>
                                    <span>About US</span>
                                </a>
                                <a href="{{ route('gallery.index') }}" class="nav-dropdown-item {{ request()->routeIs('gallery.*') ? 'is-active' : '' }}">
                                    <i data-lucide="image" class="w-4 h-4 text-[#C8A46B]"></i>
                                    <span>Gallery</span>
                                </a>
                                <a href="{{ route('certificates.index') }}" class="nav-dropdown-item {{ request()->routeIs('certificates.*') ? 'is-active' : '' }}">
                                    <i data-lucide="shield-check" class="w-4 h-4 text-[#C8A46B]"></i>
                                    <span>Certificates</span>
                                </a>
                                <a href="{{ route('contact') }}" class="nav-dropdown-item {{ request()->routeIs('contact*') ? 'is-active' : '' }}">
                                    <i data-lucide="mail" class="w-4 h-4 text-[#C8A46B]"></i>
                                    <span>Contact Us</span>
                                </a>
                                <a href="{{ route('pages.faq') }}" class="nav-dropdown-item {{ request()->routeIs('pages.faq') ? 'is-active' : '' }}">
                                    <i data-lucide="check" class="w-4 h-4 text-[#C8A46B]"></i>
                                    <span>FAQ</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('shop') }}" class="nav-link-underline hover:text-celestial transition {{ request()->routeIs('shop') ? 'text-celestial font-semibold is-active' : '' }}">Shop</a>

                    @if ($dynamicMenus->isNotEmpty())
                        @foreach ($dynamicMenus as $menu)
                            @php
                                $hasChildren = $menu->children->isNotEmpty();
                                $isMega = $hasChildren && ($menu->columns >= 3 || $menu->group_key === 'gifting');
                            @endphp
                            <div
                                class="{{ $isMega ? 'nav-mega-wrap' : 'nav-dropdown-wrap' }}"
                                x-data="{ open: false }"
                                @mouseenter="open = true"
                                @mouseleave="open = false"
                                @keydown.escape.window="open = false"
                            >
                                <a
                                    href="{{ $menu->url ?: '#' }}"
                                    @if ($menu->url === '#') @click.prevent="open = !open" @endif
                                    @focus="open = true"
                                    class="nav-link-underline inline-flex items-center gap-0.5 hover:text-celestial transition"
                                    @if ($hasChildren) aria-haspopup="true" :aria-expanded="open.toString()" @endif
                                >
                                    <span>{{ $menu->title }}</span>
                                    @if ($hasChildren)
                                        <button type="button" @click.prevent.stop="open = !open" class="nav-trigger-btn opacity-70" aria-label="Toggle {{ $menu->title }} menu">
                                            <svg class="w-3 h-3" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" /></svg>
                                        </button>
                                    @endif
                                </a>

                                @if ($hasChildren)
                                    <div
                                        x-show="open"
                                        x-cloak
                                        x-transition:enter="transition ease-out duration-150"
                                        x-transition:enter-start="opacity-0 translate-y-1"
                                        x-transition:enter-end="opacity-100 translate-y-0"
                                        x-transition:leave="transition ease-in duration-100"
                                        x-transition:leave-start="opacity-100 translate-y-0"
                                        x-transition:leave-end="opacity-0 translate-y-1"
                                        class="{{ $isMega ? 'nav-mega-panel' : 'nav-dropdown-panel' }}"
                                    >
                                        @if ($menu->group_key === 'gifting')
                                            <div class="nav-mega-card">
                                                <div class="mega-gifting-grid">
                                                    @foreach ($menu->children as $child)
                                                        <a href="{{ $child->url }}" class="mega-gifting-card">
                                                            <span class="h-10 w-10 rounded-full bg-white border border-[#C8A46B]/50 flex items-center justify-center text-[#5B3A62] shadow-sm">
                                                                <i data-lucide="gift" class="w-4 h-4"></i>
                                                            </span>
                                                            <span class="font-serif text-base font-semibold text-celestial">{{ $child->title }}</span>
                                                        </a>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @elseif ($menu->columns >= 3)
                                            <div class="nav-mega-card">
                                                <div class="{{ $menu->columns >= 5 ? 'mega-grid-5' : 'mega-grid-3' }}">
                                                    @foreach ($menu->children as $child)
                                                        <a href="{{ $child->url }}" class="mega-link">
                                                            <span>{{ $child->title }}</span>
                                                        </a>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @else
                                            <div class="nav-dropdown-card nav-dropdown-scroll">
                                                @foreach ($menu->children as $child)
                                                    <a href="{{ $child->url }}" class="nav-dropdown-item">
                                                        @if ($child->swatch_color)
                                                            <span class="color-swatch-dot" style="background: {{ $child->swatch_color }};"></span>
                                                        @endif
                                                        <span>{{ $child->title }}</span>
                                                    </a>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    @else
                        <a href="{{ route('categories.index') }}" class="nav-link-underline hover:text-celestial transition {{ request()->routeIs('categories.*') ? 'text-celestial font-semibold is-active' : '' }}">Categories</a>
                        <a href="{{ route('meanings.index') }}" class="nav-link-underline hover:text-celestial transition {{ request()->routeIs('meanings.*') ? 'text-celestial font-semibold is-active' : '' }}">Meanings</a>
                        <a href="{{ route('crystals.index') }}" class="nav-link-underline hover:text-celestial transition {{ request()->routeIs('crystals.*') ? 'text-celestial font-semibold is-active' : '' }}">Crystals</a>
                        <a href="{{ route('gifting.index') }}" class="nav-link-underline hover:text-celestial transition {{ request()->routeIs('gifting.*') ? 'text-celestial font-semibold is-active' : '' }}">Gifting</a>
                    @endif

                    <a href="{{ route('booking.create') }}" class="nav-link-underline hover:text-celestial transition {{ request()->routeIs('booking.*') ? 'text-celestial font-semibold is-active' : '' }}">Book</a>
                    <a href="{{ route('blog.index') }}" class="nav-link-underline hover:text-celestial transition {{ request()->routeIs('blog.*') ? 'text-celestial font-semibold is-active' : '' }}">Journal</a>
                </nav>

                {{-- Action Icons --}}
                <div class="flex items-center gap-1.5 sm:gap-2.5">
                    <button
                        type="button"
                        @click="openSearch()"
                        class="inline-flex items-center justify-center rounded-full p-2.5 text-ink hover:bg-ivory-soft hover:text-celestial transition"
                        aria-label="Search"
                    >
                        <i data-lucide="search" class="w-5 h-5"></i>
                    </button>
                    <a href="{{ auth()->check() ? route('wishlist.index') : route('login') }}" class="hidden sm:inline-flex items-center justify-center rounded-full p-2.5 text-ink hover:bg-ivory-soft hover:text-celestial transition" aria-label="Wishlist">
                        <i data-lucide="heart" class="w-5 h-5"></i>
                    </a>
                    <a href="{{ auth()->check() ? route('account.dashboard') : route('login') }}" class="hidden sm:inline-flex items-center justify-center rounded-full p-2.5 text-ink hover:bg-ivory-soft hover:text-celestial transition" aria-label="Account">
                        <i data-lucide="user" class="w-5 h-5"></i>
                    </a>
                    <button
                        type="button"
                        @click="$store.cartDrawer.toggle()"
                        class="relative inline-flex items-center gap-2 rounded-full border border-ivory-deep bg-white px-3.5 py-2 text-sm font-medium text-celestial shadow-sm hover:border-champagne transition"
                        aria-label="Open Cart"
                    >
                        <i data-lucide="shopping-bag" class="w-4 h-4"></i>
                        <span class="hidden sm:inline">Bag</span>
                        <span data-bag-badge class="inline-flex h-5 min-w-[20px] items-center justify-center rounded-full bg-celestial px-1.5 text-[11px] font-semibold text-white" x-text="$store.cartDrawer.count">0</span>
                    </button>
                </div>
            </div>
        </div>
    </header>

    {{-- Live AJAX Search Bar Overlay --}}
    <div x-show="searchOpen" x-cloak class="fixed inset-0 z-50 flex items-start justify-center pt-20 px-4">
        <div class="fixed inset-0 bg-ink/40 backdrop-blur-sm" @click="searchOpen = false"></div>
        <div class="relative w-full max-w-2xl rounded-2xl bg-ivory p-6 shadow-2xl border border-ivory-deep">
            <form action="{{ route('shop') }}" method="GET" class="flex items-center gap-3">
                <i data-lucide="search" class="w-5 h-5 text-champagne-dark shrink-0"></i>
                <input
                    x-ref="searchInput"
                    x-model="searchQuery"
                    @input.debounce.250ms="fetchSuggestions()"
                    type="text"
                    name="q"
                    placeholder="Search crystals, pyrite bracelet, rose quartz, rudraksha..."
                    class="w-full bg-transparent border-0 text-base text-ink placeholder-ink-subtle focus:ring-0"
                >
                <button type="button" @click="searchOpen = false" class="p-1.5 rounded-lg hover:bg-ivory-soft">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </form>

            <div x-show="suggestions.length > 0" class="mt-4 pt-4 border-t border-ivory-deep space-y-2 max-h-80 overflow-y-auto">
                <template x-for="item in suggestions" :key="item.url">
                    <a :href="item.url" class="flex items-center justify-between gap-4 rounded-xl bg-white p-3 hover:bg-ivory-soft transition border border-ivory-deep/50">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="h-11 w-11 rounded-lg bg-ivory-soft overflow-hidden shrink-0 flex items-center justify-center text-champagne-dark">
                                <template x-if="item.image">
                                    <img :src="item.image" :alt="item.name" class="h-full w-full object-cover">
                                </template>
                                <template x-if="!item.image">
                                    <i data-lucide="sparkles" class="w-4 h-4"></i>
                                </template>
                            </div>
                            <span class="text-sm font-medium text-celestial truncate" x-text="item.name"></span>
                        </div>
                        <span class="text-sm font-semibold text-champagne-dark shrink-0">₹<span x-text="item.price"></span></span>
                    </a>
                </template>
            </div>
        </div>
    </div>

    {{-- Quick View Modal --}}
    <div x-show="quickView.open" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="fixed inset-0 bg-ink/40 backdrop-blur-sm" @click="quickView.open = false"></div>
        <div class="relative w-full max-w-2xl rounded-2xl bg-ivory p-6 sm:p-8 shadow-2xl border border-ivory-deep">
            <button type="button" @click="quickView.open = false" class="absolute top-4 right-4 p-2 rounded-lg hover:bg-ivory-soft">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>

            <template x-if="quickView.loading">
                <div class="py-16 text-center text-sm text-ink-muted">Loading crystal details...</div>
            </template>

            <template x-if="!quickView.loading && quickView.product">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 items-start">
                    <div class="aspect-square rounded-2xl bg-ivory-soft overflow-hidden flex items-center justify-center border border-ivory-deep">
                        <template x-if="quickView.product.image">
                            <img :src="quickView.product.image" :alt="quickView.product.name" class="h-full w-full object-cover">
                        </template>
                        <template x-if="!quickView.product.image">
                            <div class="text-center p-6 text-champagne-dark">
                                <i data-lucide="gem" class="w-12 h-12 mx-auto"></i>
                                <span class="block mt-2 text-xs uppercase tracking-widest" x-text="quickView.product.category || 'Sacred Crystal'"></span>
                            </div>
                        </template>
                    </div>
                    <div>
                        <span class="text-xs font-semibold uppercase tracking-widest text-champagne-dark" x-text="quickView.product.category || 'Divine Aura'"></span>
                        <h3 class="mt-1 font-serif text-2xl font-semibold text-celestial" x-text="quickView.product.name"></h3>
                        <p class="mt-2 text-xs text-ink-subtle">SKU: <span x-text="quickView.product.sku"></span></p>
                        <div class="mt-4 flex items-baseline gap-2">
                            <span class="text-2xl font-semibold text-celestial">₹<span x-text="Number(quickView.product.price).toLocaleString('en-IN')"></span></span>
                            <template x-if="quickView.product.compare_at_price && quickView.product.compare_at_price > quickView.product.price">
                                <span class="text-sm text-ink-subtle line-through">₹<span x-text="Number(quickView.product.compare_at_price).toLocaleString('en-IN')"></span></span>
                            </template>
                        </div>
                        <p class="mt-4 text-sm text-ink-muted leading-relaxed" x-text="quickView.product.short_description"></p>
                        <template x-if="quickView.product.variants && quickView.product.variants.length > 0">
                            <div class="mt-4">
                                <label class="block text-[11px] font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Option</label>
                                <select x-model="quickView.variantId" class="input-luxury !py-2 text-xs">
                                    <template x-for="v in quickView.product.variants" :key="v.id">
                                        <option :value="v.id" x-text="v.name + ' — ₹' + Number(v.price).toLocaleString('en-IN')"></option>
                                    </template>
                                </select>
                            </div>
                        </template>
                        <div class="mt-6 flex flex-wrap gap-3">
                            <button
                                type="button"
                                @click="addFromQuickView()"
                                class="btn-primary flex-1 justify-center"
                            >
                                Add to Bag
                            </button>
                            <a :href="quickView.product.url" class="btn-secondary justify-center">Full Details</a>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </div>

    {{-- Mobile Slide-Over Navigation --}}
    <div x-show="mobileMenuOpen" x-cloak class="fixed inset-0 z-50 lg:hidden">
        <div class="fixed inset-0 bg-ink/30 backdrop-blur-sm" @click="mobileMenuOpen = false"></div>
        <div class="fixed inset-y-0 left-0 w-80 max-w-[85vw] bg-ivory p-6 shadow-2xl flex flex-col justify-between overflow-y-auto">
            <div>
                <div class="flex items-center justify-between pb-5 border-b border-ivory-deep">
                    <span class="font-serif text-xl font-semibold text-celestial">Divine Aura</span>
                    <button type="button" @click="mobileMenuOpen = false" class="p-2 rounded-lg hover:bg-ivory-soft">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>
                <div class="mt-6 flex flex-col gap-1.5 text-sm font-medium text-ink">
                    <a href="{{ route('home') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 hover:bg-lavender-band">
                        <i data-lucide="sparkles" class="w-4 h-4 text-[#C8A46B]"></i> Home
                    </a>
                    <a href="{{ route('shop') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 hover:bg-lavender-band">
                        <i data-lucide="shopping-bag" class="w-4 h-4 text-[#C8A46B]"></i> Shop All
                    </a>

                    @if ($dynamicMenus->isNotEmpty())
                        @foreach ($dynamicMenus as $menu)
                            <div x-data="{ subOpen: false }" class="rounded-xl">
                                <button type="button" @click="subOpen = !subOpen" class="w-full flex items-center justify-between gap-3 rounded-xl px-3 py-2.5 hover:bg-lavender-band text-left">
                                    <span class="flex items-center gap-3"><i data-lucide="gem" class="w-4 h-4 text-[#C8A46B]"></i> {{ $menu->title }}</span>
                                    <span class="text-xs text-[#5B3A62]" x-text="subOpen ? '−' : '+'"></span>
                                </button>
                                <div x-show="subOpen" x-cloak class="pl-8 pr-2 pb-2 space-y-1 text-xs max-h-60 overflow-y-auto">
                                    @if ($menu->url && $menu->url !== '#')
                                        <a href="{{ $menu->url }}" class="block rounded-lg px-3 py-1.5 font-semibold text-[#5B3A62] hover:bg-lavender-band">View All {{ $menu->title }}</a>
                                    @endif
                                    @foreach ($menu->children as $child)
                                        <a href="{{ $child->url }}" class="flex items-center gap-2 rounded-lg px-3 py-1.5 hover:bg-lavender-band">
                                            @if ($child->swatch_color)
                                                <span class="color-swatch-dot" style="background: {{ $child->swatch_color }};"></span>
                                            @endif
                                            <span>{{ $child->title }}</span>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    @else
                        <a href="{{ route('categories.index') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 hover:bg-lavender-band">
                            <i data-lucide="gem" class="w-4 h-4 text-[#C8A46B]"></i> Categories
                        </a>
                        <a href="{{ route('meanings.index') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 hover:bg-lavender-band">
                            <i data-lucide="sparkles" class="w-4 h-4 text-[#C8A46B]"></i> Shop by Meaning
                        </a>
                        <a href="{{ route('crystals.index') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 hover:bg-lavender-band">
                            <i data-lucide="hexagon" class="w-4 h-4 text-[#C8A46B]"></i> Crystals
                        </a>
                        <a href="{{ route('gifting.index') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 hover:bg-lavender-band">
                            <i data-lucide="gift" class="w-4 h-4 text-[#C8A46B]"></i> Gifting
                        </a>
                    @endif
                    <a href="{{ route('booking.create') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 hover:bg-lavender-band">
                        <i data-lucide="sparkles" class="w-4 h-4 text-[#C8A46B]"></i> Book Consultation
                    </a>
                    <div x-data="{ aboutMobileOpen: false }" class="rounded-xl">
                        <button type="button" @click="aboutMobileOpen = !aboutMobileOpen" class="w-full flex items-center justify-between gap-3 rounded-xl px-3 py-2.5 hover:bg-lavender-band text-left">
                            <span class="flex items-center gap-3"><i data-lucide="sparkles" class="w-4 h-4 text-[#C8A46B]"></i> About Us</span>
                            <span class="text-xs text-[#5B3A62]" x-text="aboutMobileOpen ? '−' : '+'"></span>
                        </button>
                        <div x-show="aboutMobileOpen" x-cloak class="pl-8 pr-2 pb-1 space-y-1 text-xs">
                            <a href="{{ route('pages.about') }}" class="block rounded-lg px-3 py-2 hover:bg-lavender-band">About Ankita &amp; Sanctuary</a>
                            <a href="{{ route('gallery.index') }}" class="block rounded-lg px-3 py-2 hover:bg-lavender-band">Gallery</a>
                            <a href="{{ route('certificates.index') }}" class="block rounded-lg px-3 py-2 hover:bg-lavender-band">Certificates</a>
                            <a href="{{ route('contact') }}" class="block rounded-lg px-3 py-2 hover:bg-lavender-band">Contact Us</a>
                            <a href="{{ route('pages.faq') }}" class="block rounded-lg px-3 py-2 hover:bg-lavender-band">FAQ</a>
                        </div>
                    </div>
                    <a href="{{ route('blog.index') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 hover:bg-lavender-band">
                        <i data-lucide="file-text" class="w-4 h-4 text-[#C8A46B]"></i> Journal
                    </a>
                    <a href="{{ route('order.track') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 hover:bg-lavender-band">
                        <i data-lucide="shield-check" class="w-4 h-4 text-[#C8A46B]"></i> Track Order
                    </a>
                    <a href="{{ auth()->check() ? route('account.dashboard') : route('login') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 hover:bg-lavender-band">
                        <i data-lucide="user" class="w-4 h-4 text-[#C8A46B]"></i> {{ auth()->check() ? 'My Account' : 'Sign In' }}
                    </a>
                </div>
            </div>
            <div class="pt-6 border-t border-ivory-deep text-xs text-ink-muted">
                Authentic Spiritual Jewelry &amp; Healing Crystals
            </div>
        </div>
    </div>

    {{-- Slide-Over Cart Drawer --}}
    <div x-show="$store.cartDrawer.open" x-cloak class="fixed inset-0 z-50">
        <div class="fixed inset-0 bg-ink/30 backdrop-blur-sm" @click="$store.cartDrawer.close()"></div>
        <aside class="fixed inset-y-0 right-0 w-full max-w-md bg-ivory shadow-2xl flex flex-col">
            <div class="flex items-center justify-between px-6 py-5 border-b border-ivory-deep bg-white">
                <div>
                    <h2 class="font-serif text-xl font-semibold text-celestial">Your Sacred Bag</h2>
                    <p class="text-xs text-ink-muted"><span x-text="$store.cartDrawer.count">0</span> item(s)</p>
                </div>
                <button type="button" @click="$store.cartDrawer.close()" class="p-2 rounded-lg hover:bg-ivory-soft">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <div class="flex-1 overflow-y-auto p-6 space-y-4">
                <template x-if="$store.cartDrawer.error">
                    <div class="rounded-xl border border-red-200 bg-red-50 px-3 py-2 text-xs text-red-700" x-text="$store.cartDrawer.error"></div>
                </template>

                <template x-if="$store.cartDrawer.items.length === 0">
                    <x-empty-state
                        icon="shopping-bag"
                        title="Your bag is currently empty"
                        message="Explore crystal bracelets, Rudraksha, and sacred gifts curated for positive intention."
                        actionLabel="Browse Shop"
                        :actionUrl="route('shop')"
                    />
                </template>

                <template x-for="item in $store.cartDrawer.items" :key="item.id">
                    <div class="rounded-2xl border border-ivory-deep bg-white p-4 flex gap-4 items-start">
                        <div class="h-16 w-16 rounded-xl bg-ivory-soft overflow-hidden shrink-0 flex items-center justify-center text-champagne-dark">
                            <template x-if="item.image">
                                <img :src="item.image" :alt="item.name" class="h-full w-full object-cover">
                            </template>
                            <template x-if="!item.image">
                                <i data-lucide="sparkles" class="w-5 h-5"></i>
                            </template>
                        </div>
                        <div class="flex-1 min-w-0">
                            <a :href="item.url" class="font-serif text-base font-semibold text-celestial hover:text-champagne-dark line-clamp-1" x-text="item.name"></a>
                            <template x-if="item.variant_name">
                                <p class="text-[11px] text-ink-muted" x-text="item.variant_name"></p>
                            </template>
                            <p class="mt-1 text-sm font-semibold text-celestial">₹<span x-text="Number(item.line_total).toLocaleString('en-IN')"></span></p>
                            <div class="mt-2 flex items-center justify-between">
                                <div class="inline-flex items-center rounded-full border border-ivory-deep bg-ivory/60 px-1.5 py-0.5 text-xs">
                                    <button type="button" @click="$store.cartDrawer.updateQty(item.id, item.quantity - 1)" class="px-2 py-0.5 font-semibold text-celestial">-</button>
                                    <span class="px-2 font-medium" x-text="item.quantity"></span>
                                    <button type="button" @click="$store.cartDrawer.updateQty(item.id, item.quantity + 1)" class="px-2 py-0.5 font-semibold text-celestial">+</button>
                                </div>
                                <button type="button" @click="$store.cartDrawer.remove(item.id)" class="text-xs text-ink-subtle hover:text-red-600">Remove</button>
                            </div>
                        </div>
                    </div>
                </template>
            </div>

            <template x-if="$store.cartDrawer.items.length > 0">
                <div class="border-t border-ivory-deep bg-white p-6 space-y-4">
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-ink-muted">Subtotal</span>
                        <span class="font-serif text-xl font-semibold text-celestial">₹<span x-text="Number($store.cartDrawer.subtotal).toLocaleString('en-IN')"></span></span>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <a href="{{ route('cart.index') }}" class="btn-secondary justify-center !py-2.5">View Cart</a>
                        <a href="{{ route('checkout.index') }}" class="btn-primary justify-center !py-2.5">Checkout</a>
                    </div>
                </div>
            </template>
        </aside>
    </div>

    {{-- Flash Alerts --}}
    @if (session('success') || session('error'))
        <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 pt-4">
            @if (session('success'))
                <div class="rounded-xl border border-sage-muted bg-sage/60 px-4 py-3 text-sm text-celestial">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">{{ session('error') }}</div>
            @endif
        </div>
    @endif

    {{-- Main Page Content --}}
    <main class="flex-1">
        @yield('content')
    </main>

    {{-- Footer (#4A2852) --}}
    <footer class="site-footer mt-0">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">
                <div>
                    <div class="flex items-center gap-3">
                        <img src="{{ asset('images/newlogo.png') }}" alt="Divine Aura — Wear Your Energy" class="h-12 w-auto max-w-[200px] rounded-xl bg-white/95 px-2.5 py-1 object-contain border border-[#C8A46B]/50 shrink-0">
                    </div>
                    <p class="mt-4 text-sm leading-relaxed text-white/80">
                        Thoughtfully curated crystals, Rudraksha beads, spiritual jewelry, and meaningful gift hampers designed to bring serenity and intention into everyday life.
                    </p>
                </div>
                <div>
                    <h4 class="text-xs font-semibold uppercase tracking-[0.18em]" style="color: #C8A46B;">Explore</h4>
                    <ul class="mt-4 space-y-2.5 text-sm">
                        <li><a href="{{ route('shop') }}" class="transition">Shop All</a></li>
                        <li><a href="{{ route('categories.index') }}" class="transition">Shop by Category</a></li>
                        <li><a href="{{ route('meanings.index') }}" class="transition">Shop by Meaning</a></li>
                        <li><a href="{{ route('crystals.index') }}" class="transition">Crystal Collection</a></li>
                        <li><a href="{{ route('gifting.index') }}" class="transition">Gifting &amp; Corporate</a></li>
                        <li><a href="{{ route('gallery.index') }}" class="transition">Sanctuary Gallery</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-xs font-semibold uppercase tracking-[0.18em]" style="color: #C8A46B;">Customer Care</h4>
                    <ul class="mt-4 space-y-2.5 text-sm">
                        <li><a href="{{ route('booking.create') }}" class="transition">Book a Consultation</a></li>
                        <li><a href="{{ route('certificates.index') }}" class="transition">Official Certificates</a></li>
                        <li><a href="{{ route('order.track') }}" class="transition">Track Your Order</a></li>
                        <li><a href="{{ route('pages.about') }}" class="transition">About Us</a></li>
                        <li><a href="{{ route('contact') }}" class="transition">Contact Us</a></li>
                        <li><a href="{{ route('pages.faq') }}" class="transition">FAQ</a></li>
                        <li><a href="{{ route('pages.shipping') }}" class="transition">Shipping Policy</a></li>
                        <li><a href="{{ route('pages.returns') }}" class="transition">Returns &amp; Refunds</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-xs font-semibold uppercase tracking-[0.18em]" style="color: #C8A46B;">Stay Connected</h4>
                    <p class="mt-4 text-sm text-white/80">Receive crystal guides, new arrivals, and festive gifting inspirations.</p>
                    <form method="POST" action="{{ route('newsletter.subscribe') }}" class="mt-4 flex gap-2">
                        @csrf
                        <input type="email" name="email" required placeholder="Your email address" class="input-luxury !py-2 !bg-white/95 !text-ink">
                        <button type="submit" class="btn-gold !px-4 !py-2">Join</button>
                    </form>
                </div>
            </div>

            <div class="mt-12 pt-8 border-t border-white/15 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-white/70">
                <p>&copy; {{ date('Y') }} Divine Aura. All rights reserved.</p>
                <div class="flex flex-wrap items-center gap-5">
                    <a href="{{ route('pages.privacy') }}">Privacy Policy</a>
                    <a href="{{ route('pages.terms') }}">Terms &amp; Conditions</a>
                    <span class="text-[11px] text-white/60">Spiritual descriptions reflect traditional beliefs, not medical claims.</span>
                </div>
            </div>
        </div>
    </footer>

    {{-- Mobile App Fixed Bottom Tab Bar --}}
    <nav class="mobile-app-nav" aria-label="Mobile app navigation">
        <a href="{{ route('home') }}" class="mobile-app-tab {{ request()->routeIs('home') ? 'mobile-app-tab-active' : '' }}">
            <i data-lucide="sparkles" class="w-5 h-5"></i>
            <span>Home</span>
        </a>
        <a href="{{ route('shop') }}" class="mobile-app-tab {{ request()->routeIs('shop') || request()->routeIs('categories.*') ? 'mobile-app-tab-active' : '' }}">
            <i data-lucide="gem" class="w-5 h-5"></i>
            <span>Shop</span>
        </a>
        <a href="{{ route('crystals.index') }}" class="mobile-app-tab {{ request()->routeIs('crystals.*') ? 'mobile-app-tab-active' : '' }}">
            <i data-lucide="hexagon" class="w-5 h-5"></i>
            <span>Crystals</span>
        </a>
        <button type="button" @click="$store.cartDrawer.toggle()" class="mobile-app-tab">
            <span class="relative">
                <i data-lucide="shopping-bag" class="w-5 h-5"></i>
                <span
                    data-bag-badge
                    x-show="$store.cartDrawer.count > 0"
                    x-text="$store.cartDrawer.count"
                    x-cloak
                    class="absolute -top-1.5 -right-2.5 inline-flex h-4 min-w-[16px] items-center justify-center rounded-full bg-celestial px-1 text-[9px] font-bold text-white"
                ></span>
            </span>
            <span>Bag</span>
        </button>
        <a href="{{ auth()->check() ? route('account.dashboard') : route('login') }}" class="mobile-app-tab {{ request()->routeIs('account.*') || request()->routeIs('login') ? 'mobile-app-tab-active' : '' }}">
            <i data-lucide="user" class="w-5 h-5"></i>
            <span>Account</span>
        </a>
    </nav>

    @php
        $waDigits = config('divine.whatsapp_number', '919575370343');
        $waDisplay = config('divine.whatsapp_display', '+91 95753 70343');
        $waHref = 'https://wa.me/' . $waDigits . '?text=' . urlencode('Namaste Divine Aura, I would like to connect with you.');
    @endphp

    {{-- Right-Side Icon-Only Dock (Back to Top, Download PWA, WhatsApp, AI Assistant) --}}
    <div
        x-data="Object.assign(divineAssistant({
            minDate: @js(now()->format('Y-m-d')),
            userName: @js(auth()->user()?->name ?? ''),
            userEmail: @js(auth()->user()?->email ?? ''),
            userPhone: @js(auth()->user()?->phone ?? ''),
            whatsappDisplay: @js($waDisplay),
            urls: {
                bookEndpoint: @js(route('assistant.book')),
                slotsEndpoint: @js(route('booking.slots')),
                bookPage: @js(route('booking.create')),
                crystals: @js(route('crystals.index')),
                certificates: @js(route('certificates.index')),
                gallery: @js(route('gallery.index')),
                shop: @js(route('shop')),
                gifting: @js(route('gifting.index')),
                about: @js(route('pages.about')),
                contact: @js(route('contact')),
                track: @js(route('order.track')),
                login: @js(auth()->check() ? route('account.orders') : route('login')),
                whatsapp: @js($waHref),
            }
        }), {
            globalPwaOpen: false,
            globalPwaTab: (/iPad|iPhone|iPod/.test(navigator.userAgent)) ? 'ios' : 'android',
            async handleDockPwaClick() {
                if (typeof window.daTriggerPwaInstall === 'function') {
                    const res = await window.daTriggerPwaInstall();
                    if (res === 'accepted') return;
                }
                const contactModalHost = document.querySelector('[data-contact-pwa]');
                if (contactModalHost) {
                    window.dispatchEvent(new CustomEvent('da-open-pwa-modal'));
                } else {
                    this.globalPwaOpen = true;
                }
            }
        })"
        @keydown.escape.window="open = false; globalPwaOpen = false"
    >
        <div class="floating-right-dock" x-show="!open">
            {{-- 1. Back to Top Icon (Appears after scroll) --}}
            <button
                id="da-scroll-top-btn"
                type="button"
                class="floating-dock-btn floating-top-btn"
                aria-label="Back to Top"
                title="Back to Top"
            >
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <polyline points="18 15 12 9 6 15"/>
                </svg>
            </button>

            {{-- 2. PWA App Download Icon Only --}}
            <button
                type="button"
                @click="handleDockPwaClick()"
                class="floating-dock-btn floating-pwa-btn"
                aria-label="Download Divine Aura App"
                title="Download Mobile App (Android & iOS)"
            >
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                    <polyline points="7 10 12 15 17 10"/>
                    <line x1="12" y1="15" x2="12" y2="3"/>
                </svg>
            </button>

            {{-- 3. WhatsApp Icon Only --}}
            <a
                href="{{ $waHref }}"
                target="_blank"
                rel="noopener"
                class="floating-dock-btn floating-wa-btn"
                aria-label="WhatsApp Chat {{ $waDisplay }}"
                title="WhatsApp ({{ $waDisplay }})"
            >
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91C2.13 13.66 2.59 15.36 3.45 16.86L2.05 22L7.3 20.62C8.75 21.41 10.38 21.83 12.04 21.83C17.5 21.83 21.95 17.38 21.95 11.92C21.95 9.27 20.92 6.78 19.05 4.91C17.18 3.03 14.69 2 12.04 2ZM17.47 16.21C17.24 16.86 16.12 17.46 15.61 17.53C15.13 17.6 14.53 17.63 13.87 17.42C13.47 17.29 12.95 17.12 12.29 16.83C9.5 15.62 7.68 12.8 7.54 12.61C7.4 12.42 6.4 11.1 6.4 9.73C6.4 8.36 7.12 7.69 7.37 7.42C7.62 7.15 7.92 7.08 8.1 7.08C8.28 7.08 8.46 7.08 8.62 7.09C8.79 7.1 9.01 7.03 9.23 7.56C9.46 8.11 10.01 9.46 10.08 9.6C10.15 9.74 10.19 9.91 10.1 10.09C10.01 10.27 9.96 10.38 9.82 10.54C9.68 10.7 9.53 10.9 9.41 11.02C9.27 11.16 9.13 11.31 9.29 11.58C9.45 11.85 10 12.75 10.82 13.48C11.87 14.42 12.76 14.71 13.03 14.84C13.3 14.98 13.46 14.95 13.62 14.77C13.78 14.59 14.31 13.97 14.49 13.7C14.67 13.43 14.86 13.47 15.11 13.56C15.36 13.65 16.72 14.32 17 14.46C17.27 14.6 17.45 14.67 17.52 14.78C17.59 14.9 17.59 15.56 17.47 16.21Z"/>
                </svg>
            </a>

            {{-- 4. AI Assistant Icon Only --}}
            <button
                type="button"
                @click="toggle()"
                class="floating-dock-btn floating-ai-btn"
                aria-label="Open AI Assistant"
                title="AI Assistant"
            >
                <svg class="w-5 h-5 text-[#C8A46B]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 3l1.9 5.8L20 10l-6.1 1.2L12 17l-1.9-5.8L4 10l6.1-1.2L12 3z"/>
                    <path d="M5 19l.8 2.2L8 22l-2.2.8L5 25l-.8-2.2L2 22l2.2-.8L5 19z" transform="translate(0 -3)"/>
                </svg>
            </button>
        </div>

        {{-- Global PWA Install Guide Modal (accessible from Download icon on every page) --}}
        <div
            x-show="globalPwaOpen"
            x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#1F1024]/75 backdrop-blur-sm"
            @click.self="globalPwaOpen = false"
            role="dialog"
            aria-modal="true"
            aria-label="Download Divine Aura App"
        >
            <div class="relative w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl border border-[#C8A46B]/50">
                <div class="flex items-start justify-between gap-3 pb-3 border-b border-ivory-deep">
                    <div class="flex items-center gap-3">
                        <img src="{{ asset('images/newlogo.png') }}" alt="Divine Aura App" class="h-10 w-auto max-w-[140px] rounded-xl border border-[#C8A46B]/50 object-contain px-1.5 bg-white">
                        <div>
                            <span class="text-[10px] font-semibold uppercase tracking-[0.2em] text-[#A68249]">Install Mobile App</span>
                            <h3 class="font-serif text-xl font-semibold text-[#5B3A62]">Divine Aura App</h3>
                        </div>
                    </div>
                    <button type="button" @click="globalPwaOpen = false" class="p-1.5 rounded-full hover:bg-lavender-band text-[#5B3A62]" aria-label="Close">
                        <i data-lucide="x" class="w-4 h-4"></i>
                    </button>
                </div>

                <div class="mt-4 grid grid-cols-2 gap-2 rounded-xl bg-ivory-soft p-1 border border-ivory-deep text-xs font-semibold">
                    <button type="button" @click="globalPwaTab = 'android'" :class="globalPwaTab === 'android' ? 'bg-[#5B3A62] text-white' : 'text-ink-muted'" class="rounded-lg py-1.5">Android</button>
                    <button type="button" @click="globalPwaTab = 'ios'" :class="globalPwaTab === 'ios' ? 'bg-[#5B3A62] text-white' : 'text-ink-muted'" class="rounded-lg py-1.5">iOS (iPhone)</button>
                </div>

                <div x-show="globalPwaTab === 'android'" class="mt-4 space-y-2 text-xs text-ink">
                    <p>1. Open in <strong>Chrome</strong> browser on Android.</p>
                    <p>2. Tap menu <strong>(&#8942;)</strong> &rarr; <strong>"Add to Home screen"</strong> / <strong>"Install app"</strong>.</p>
                    <p>3. Tap <strong>Install</strong> for full-screen mobile app icon.</p>
                </div>
                <div x-show="globalPwaTab === 'ios'" x-cloak class="mt-4 space-y-2 text-xs text-ink">
                    <p>1. Open in <strong>Safari</strong> browser on iPhone / iPad.</p>
                    <p>2. Tap <strong>Share (&#9112;)</strong> &rarr; <strong>"Add to Home Screen"</strong>.</p>
                    <p>3. Tap <strong>Add</strong> in the top-right corner.</p>
                </div>

                <div class="mt-5 flex justify-end gap-2">
                    <a href="{{ route('contact') }}" class="btn-secondary !py-2 !px-4 text-xs">Full App Guide</a>
                    <button type="button" @click="globalPwaOpen = false" class="btn-primary !py-2 !px-4 text-xs">Done</button>
                </div>
            </div>
        </div>

        <div x-show="open" x-cloak class="ai-chat-panel" role="dialog" aria-label="Divine Aura AI Assistant">
            {{-- Header --}}
            <div style="background: linear-gradient(135deg, #4A2852 0%, #5B3A62 100%);" class="px-4 py-3 text-white flex items-center justify-between gap-2">
                <div class="flex items-center gap-2.5 min-w-0">
                    <span class="h-8 w-8 rounded-full bg-white/15 border border-[#C8A46B]/60 flex items-center justify-center text-[#C8A46B] shrink-0">
                        <i data-lucide="sparkles" class="w-4 h-4"></i>
                    </span>
                    <div class="min-w-0">
                        <p class="font-serif text-lg font-medium leading-none truncate">Divine Assistant</p>
                        <p class="text-[10px] uppercase tracking-[0.16em] text-[#C8A46B] mt-0.5 truncate">Tap Options &bull; Book &amp; Explore</p>
                    </div>
                </div>
                <div class="flex items-center gap-1.5 shrink-0">
                    <button
                        type="button"
                        @click="resetMenu(true)"
                        class="rounded-full bg-white/15 hover:bg-white/25 px-2.5 py-1 text-[10px] font-semibold uppercase tracking-wider text-white transition"
                        title="Back to Main Menu"
                    >
                        Menu
                    </button>
                    <button type="button" @click="open = false" class="p-1.5 rounded-full hover:bg-white/10 text-white" aria-label="Close AI Assistant">
                        <i data-lucide="x" class="w-4 h-4"></i>
                    </button>
                </div>
            </div>

            {{-- Conversation Body --}}
            <div x-ref="chatScroll" class="flex-1 overflow-y-auto p-3.5 space-y-3 bg-[#FAF7F2] text-xs">
                <template x-for="msg in messages" :key="msg.id">
                    <div :class="msg.sender === 'user' ? 'flex justify-end' : 'flex justify-start'">
                        <div
                            :class="msg.sender === 'user'
                                ? 'bg-[#5B3A62] text-white rounded-2xl rounded-br-sm px-3.5 py-2 max-w-[82%] font-medium'
                                : 'bg-white border border-[#E6DCEB] text-ink rounded-2xl rounded-bl-sm p-3.5 w-full shadow-sm'"
                        >
                            <p class="leading-relaxed" x-text="msg.text"></p>

                            {{-- 1. Main Quick Menu Cards --}}
                            <template x-if="msg.isWelcomeMenu">
                                <div class="mt-3 space-y-2">
                                    <button type="button" @click="openBookingFlow()" class="assistant-option-card">
                                        <div>
                                            <span class="block text-xs font-semibold text-[#5B3A62]">Book Consultation</span>
                                            <span class="block text-[11px] text-ink-muted">Book with Ankita Garg in 3 easy steps</span>
                                        </div>
                                        <span class="text-xs font-bold text-[#A68249]">&rarr;</span>
                                    </button>

                                    <button type="button" @click="openCrystalFinder()" class="assistant-option-card">
                                        <div>
                                            <span class="block text-xs font-semibold text-[#5B3A62]">Find Right Crystal</span>
                                            <span class="block text-[11px] text-ink-muted">Choose by Wealth, Love, Peace or Protection</span>
                                        </div>
                                        <span class="text-xs font-bold text-[#A68249]">&rarr;</span>
                                    </button>

                                    <button type="button" @click="openShopMenu()" class="assistant-option-card">
                                        <div>
                                            <span class="block text-xs font-semibold text-[#5B3A62]">Browse Shop &amp; Gift Boxes</span>
                                            <span class="block text-[11px] text-ink-muted">Crystals, bracelets, Rudraksha &amp; gallery</span>
                                        </div>
                                        <span class="text-xs font-bold text-[#A68249]">&rarr;</span>
                                    </button>

                                    <button type="button" @click="openOrderHelp()" class="assistant-option-card">
                                        <div>
                                            <span class="block text-xs font-semibold text-[#5B3A62]">Track Order / My Account</span>
                                            <span class="block text-[11px] text-ink-muted">Check order status or sign in</span>
                                        </div>
                                        <span class="text-xs font-bold text-[#A68249]">&rarr;</span>
                                    </button>

                                    <a href="{{ $waHref }}" target="_blank" rel="noopener" class="assistant-option-card">
                                        <div>
                                            <span class="block text-xs font-semibold text-emerald-800">Chat on WhatsApp</span>
                                            <span class="block text-[11px] text-ink-muted">{{ $waDisplay }}</span>
                                        </div>
                                        <span class="text-xs font-bold text-emerald-800">&rarr;</span>
                                    </a>
                                </div>
                            </template>

                            {{-- 2. Crystal Goal Picker Cards --}}
                            <template x-if="msg.showCrystalGoals">
                                <div class="mt-3 space-y-1.5">
                                    <template x-for="goal in crystalGoals" :key="goal.key">
                                        <button type="button" @click="pickCrystalGoal(goal)" class="assistant-option-card">
                                            <div>
                                                <span class="block text-xs font-semibold text-[#5B3A62]" x-text="goal.label"></span>
                                                <span class="block text-[11px] text-[#A68249]" x-text="goal.crystal"></span>
                                            </div>
                                            <span class="text-xs font-bold text-[#5B3A62]">&rarr;</span>
                                        </button>
                                    </template>
                                </div>
                            </template>

                            {{-- 3. Visual 3-Step Booking Widget Inside Chat --}}
                            <template x-if="msg.showBookingWidget">
                                <div class="mt-3 pt-3 border-t border-[#EFE8F5]">
                                    {{-- Step 1: Choose Practice --}}
                                    <div x-show="bookingCardStep === 'practice'" class="space-y-2">
                                        <p class="text-[11px] font-semibold uppercase tracking-wider text-[#A68249]">Step 1 of 3 &bull; Choose Service</p>
                                        <template x-for="p in practiceList" :key="p.key">
                                            <button type="button" @click="selectBookingPractice(p.key)" class="assistant-option-card">
                                                <div>
                                                    <span class="block text-xs font-semibold text-[#5B3A62]" x-text="p.key"></span>
                                                    <span class="block text-[11px] text-ink-muted" x-text="p.desc"></span>
                                                </div>
                                                <span class="text-xs font-bold text-[#A68249]">&rarr;</span>
                                            </button>
                                        </template>
                                    </div>

                                    {{-- Step 2: Date & Time --}}
                                    <div x-show="bookingCardStep === 'schedule'" class="space-y-3">
                                        <div class="flex items-center justify-between">
                                            <p class="text-[11px] font-semibold uppercase tracking-wider text-[#A68249]">Step 2 of 3 &bull; Date &amp; Time</p>
                                            <span class="text-[11px] font-semibold text-[#5B3A62]" x-text="form.practice"></span>
                                        </div>

                                        <div>
                                            <label class="block text-[11px] font-semibold text-ink-muted mb-1">Preferred Date *</label>
                                            <input type="date" x-model="form.preferred_date" @change="fetchDateSlots()" min="{{ now()->format('Y-m-d') }}" class="input-luxury !py-2 !text-xs w-full">
                                        </div>

                                        <div>
                                            <div class="flex items-center justify-between mb-1.5">
                                                <label class="block text-[11px] font-semibold text-ink-muted">Available Slots (50 Min &bull; ₹1,100)</label>
                                                <span x-show="loadingDateSlots" class="text-[10px] text-[#A68249]">Loading...</span>
                                            </div>

                                            <template x-if="dateSlots.length > 0">
                                                <div class="grid grid-cols-2 gap-1.5">
                                                    <template x-for="slot in dateSlots" :key="slot.id">
                                                        <button
                                                            type="button"
                                                            :disabled="slot.is_booked"
                                                            @click="selectDateSlot(slot)"
                                                            :class="slot.is_booked
                                                                ? 'ai-slot-pill !bg-red-50 !text-red-400 !border-red-200 cursor-not-allowed opacity-75'
                                                                : (form.slot_id === slot.id ? 'ai-slot-pill is-selected' : 'ai-slot-pill')"
                                                            class="flex items-center justify-between gap-1 text-left"
                                                        >
                                                            <span x-text="slot.start_time"></span>
                                                            <span class="text-[10px]" x-text="slot.is_booked ? 'Booked' : ('₹' + Number(slot.price).toLocaleString('en-IN'))"></span>
                                                        </button>
                                                    </template>
                                                </div>
                                            </template>

                                            <template x-if="!loadingDateSlots && dateSlots.length === 0">
                                                <div class="grid grid-cols-2 gap-1.5">
                                                    <template x-for="slot in timeSlots" :key="slot">
                                                        <button
                                                            type="button"
                                                            @click="form.slot_id = null; form.preferred_time = slot"
                                                            :class="form.preferred_time === slot ? 'ai-slot-pill is-selected' : 'ai-slot-pill'"
                                                            x-text="slot"
                                                        ></button>
                                                    </template>
                                                </div>
                                            </template>
                                        </div>

                                        <template x-if="bookingError">
                                            <p class="text-[11px] text-red-600 font-medium" x-text="bookingError"></p>
                                        </template>

                                        <div class="flex items-center justify-between gap-2 pt-1">
                                            <button type="button" @click="bookingCardStep = 'practice'" class="btn-secondary !py-1.5 !px-3 text-xs">&larr; Back</button>
                                            <button type="button" @click="goToDetailsStep()" class="btn-primary !py-1.5 !px-4 text-xs">Next: Your Details &rarr;</button>
                                        </div>
                                    </div>

                                    {{-- Step 3: Contact Details --}}
                                    <div x-show="bookingCardStep === 'details'" class="space-y-2.5">
                                        <div class="flex items-center justify-between">
                                            <p class="text-[11px] font-semibold uppercase tracking-wider text-[#A68249]">Step 3 of 3 &bull; Contact Info</p>
                                            <button type="button" @click="bookingCardStep = 'schedule'" class="text-[11px] text-[#5B3A62] underline">&larr; Change Date</button>
                                        </div>

                                        <div class="rounded-lg bg-lavender-band/70 px-3 py-2 text-[11px] text-[#5B3A62] font-medium">
                                            <span x-text="form.practice"></span> &bull; <span x-text="form.preferred_date"></span> (<span x-text="form.preferred_time"></span>)
                                        </div>

                                        <div>
                                            <label class="block text-[10px] font-semibold uppercase tracking-wider text-ink-muted mb-0.5">Full Name *</label>
                                            <input type="text" x-model="form.name" placeholder="Enter your full name" class="input-luxury !py-1.5 !text-xs w-full">
                                        </div>
                                        <div>
                                            <label class="block text-[10px] font-semibold uppercase tracking-wider text-ink-muted mb-0.5">Mobile / WhatsApp Number *</label>
                                            <input type="text" x-model="form.phone" placeholder="10-digit mobile number" class="input-luxury !py-1.5 !text-xs w-full">
                                        </div>
                                        <div>
                                            <label class="block text-[10px] font-semibold uppercase tracking-wider text-ink-muted mb-0.5">Email Address *</label>
                                            <input type="email" x-model="form.email" placeholder="you@example.com" class="input-luxury !py-1.5 !text-xs w-full">
                                        </div>
                                        <div>
                                            <label class="block text-[10px] font-semibold uppercase tracking-wider text-ink-muted mb-0.5">Question / Note (Optional)</label>
                                            <textarea x-model="form.message" rows="2" placeholder="Birth details or question..." class="input-luxury !py-1.5 !text-xs w-full"></textarea>
                                        </div>

                                        <template x-if="bookingError">
                                            <p class="text-[11px] text-red-600 font-medium" x-text="bookingError"></p>
                                        </template>

                                        <button
                                            type="button"
                                            @click="submitBookingForm()"
                                            :disabled="submitting"
                                            class="btn-primary w-full justify-center !py-2 text-xs"
                                        >
                                            <span x-text="submitting ? 'Saving Booking...' : 'Confirm & Book Consultation ✓'"></span>
                                        </button>
                                    </div>

                                    {{-- Step 4: Confirmed Summary --}}
                                    <div x-show="bookingCardStep === 'done' && lastBooking" class="space-y-3 rounded-xl bg-emerald-100/70 border border-emerald-200 p-3.5 text-xs">
                                        <p class="font-semibold text-emerald-800 text-sm">Consultation Request Confirmed!</p>
                                        <p class="text-ink">Thank you, <strong x-text="lastBooking?.name"></strong>. Ankita Garg &amp; our team will connect with you shortly.</p>
                                        <div class="rounded-lg bg-white p-2.5 text-[11px] space-y-1 text-ink-muted border border-emerald-200">
                                            <div><strong>Practice:</strong> <span class="text-celestial" x-text="lastBooking?.practice"></span></div>
                                            <div><strong>Date:</strong> <span x-text="lastBooking?.preferred_date"></span> (<span x-text="lastBooking?.preferred_time"></span>)</div>
                                        </div>
                                        <div class="flex flex-wrap gap-2">
                                            <a href="{{ $waHref }}" target="_blank" rel="noopener" class="btn-primary !py-1.5 !px-3 text-[11px]">Chat on WhatsApp</a>
                                            <button type="button" @click="resetMenu(true)" class="btn-secondary !py-1.5 !px-3 text-[11px]">Main Menu</button>
                                        </div>
                                    </div>
                                </div>
                            </template>

                            {{-- Action Link Buttons --}}
                            <template x-if="msg.actionButtons && msg.actionButtons.length">
                                <div class="mt-3 flex flex-wrap gap-1.5">
                                    <template x-for="(btn, bi) in msg.actionButtons" :key="bi">
                                        <button
                                            type="button"
                                            @click="handleActionButton(btn)"
                                            :class="btn.primary ? 'bg-[#5B3A62] text-white' : 'bg-lavender-band text-[#5B3A62] border border-[#C8A46B]/50'"
                                            class="rounded-full px-3 py-1.5 text-[11px] font-semibold hover:opacity-90 transition"
                                            x-text="btn.label"
                                        ></button>
                                    </template>
                                </div>
                            </template>
                        </div>
                    </div>
                </template>
            </div>

            {{-- Footer Input --}}
            <form @submit.prevent="sendUserMessage()" class="p-3 bg-white border-t border-[#E6DCEB] flex items-center gap-2">
                <input
                    type="text"
                    x-model="inputText"
                    :disabled="submitting"
                    placeholder="Ask anything (e.g. Book, Pyrite, Order)..."
                    class="input-luxury !py-2 !text-xs flex-1"
                >
                <button
                    type="submit"
                    :disabled="submitting"
                    class="btn-primary !py-2 !px-3.5 text-xs shrink-0"
                >
                    Ask
                </button>
            </form>
        </div>
    </div>

    <script>
        function storefrontShell() {
            return {
                mobileMenuOpen: false,
                searchOpen: false,
                searchQuery: '',
                suggestions: [],
                quickView: {
                    open: false,
                    loading: false,
                    product: null,
                    variantId: null,
                },
                openSearch() {
                    this.searchOpen = true;
                    this.$nextTick(() => this.$refs.searchInput?.focus());
                },
                async fetchSuggestions() {
                    if (this.searchQuery.trim().length < 2) {
                        this.suggestions = [];
                        return;
                    }
                    try {
                        const res = await fetch(`{{ route('search.suggestions') }}?q=${encodeURIComponent(this.searchQuery)}`);
                        const data = await res.json();
                        this.suggestions = data.items || [];
                    } catch (e) {
                        this.suggestions = [];
                    }
                },
                async openQuickView(slug) {
                    this.quickView.open = true;
                    this.quickView.loading = true;
                    this.quickView.product = null;
                    this.quickView.variantId = null;
                    try {
                        const res = await fetch(`/products/${encodeURIComponent(slug)}/quick-view`);
                        const data = await res.json();
                        this.quickView.product = data;
                        if (data.variants && data.variants.length > 0) {
                            this.quickView.variantId = data.variants[0].id;
                        }
                    } catch (e) {
                        this.quickView.open = false;
                    } finally {
                        this.quickView.loading = false;
                    }
                },
                addFromQuickView() {
                    if (!this.quickView.product) return;
                    const id = this.quickView.product.id;
                    const variantId = this.quickView.variantId || null;
                    this.quickView.open = false;
                    Alpine.store('cartDrawer').add(id, variantId, 1);
                },
            };
        }
    </script>
    @stack('scripts')
</body>
</html>
