<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard — Divine Astrology')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/theme.css') }}">
    <script src="{{ asset('js/lucide.min.js') }}" defer></script>
    <script src="{{ asset('js/app.js') }}" defer></script>
    <script src="{{ asset('js/alpine.min.js') }}" defer></script>
    @stack('styles')
</head>
<body class="bg-ivory text-ink antialiased" x-data="{ sidebarOpen: false }">
    <div class="min-h-screen flex">

        {{-- Mobile Sidebar Overlay --}}
        <div x-show="sidebarOpen" x-cloak class="fixed inset-0 z-40 bg-ink/30 backdrop-blur-sm lg:hidden" @click="sidebarOpen = false"></div>

        {{-- Sidebar --}}
        <aside
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
            class="fixed inset-y-0 left-0 z-50 w-64 bg-white border-r border-ivory-deep flex flex-col transition-transform duration-200 lg:static lg:translate-x-0"
        >
            <div class="h-16 px-6 flex items-center justify-between border-b border-ivory-deep">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5">
                    <span class="h-8 w-8 rounded-lg bg-celestial text-white flex items-center justify-center font-serif font-bold">DA</span>
                    <div>
                        <span class="block font-serif text-lg font-semibold text-celestial leading-none">Divine Astrology</span>
                        <span class="block text-[10px] uppercase tracking-widest text-champagne-dark mt-0.5">Admin Console</span>
                    </div>
                </a>
                <button type="button" @click="sidebarOpen = false" class="lg:hidden p-1.5 rounded-lg hover:bg-ivory-soft">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>

            <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-1 text-sm">
                @php
                    $navItems = [
                        ['label' => 'Dashboard', 'icon' => 'layout-dashboard', 'route' => route('admin.dashboard'), 'active' => request()->routeIs('admin.dashboard')],
                        ['label' => 'Products', 'icon' => 'gem', 'route' => route('admin.products.index'), 'active' => request()->routeIs('admin.products.*')],
                        ['label' => 'Categories', 'icon' => 'folder-tree', 'route' => route('admin.categories.index'), 'active' => request()->routeIs('admin.categories.*')],
                        ['label' => 'Shop by Meaning', 'icon' => 'sparkles', 'route' => route('admin.meanings.index'), 'active' => request()->routeIs('admin.meanings.*')],
                        ['label' => 'Crystals', 'icon' => 'hexagon', 'route' => route('admin.crystals.index'), 'active' => request()->routeIs('admin.crystals.*')],
                        ['label' => 'Gifting', 'icon' => 'gift', 'route' => route('admin.gifting.index'), 'active' => request()->routeIs('admin.gifting.*')],
                        ['label' => 'Orders', 'icon' => 'shopping-bag', 'route' => route('admin.orders.index'), 'active' => request()->routeIs('admin.orders.*')],
                        ['label' => 'Payments', 'icon' => 'wallet', 'route' => route('admin.payments.index'), 'active' => request()->routeIs('admin.payments.*')],
                        ['label' => 'Customers', 'icon' => 'users', 'route' => route('admin.customers.index'), 'active' => request()->routeIs('admin.customers.*')],
                        ['label' => 'Coupons', 'icon' => 'ticket', 'route' => route('admin.coupons.index'), 'active' => request()->routeIs('admin.coupons.*')],
                        ['label' => 'Reviews', 'icon' => 'star', 'route' => route('admin.reviews.index'), 'active' => request()->routeIs('admin.reviews.*')],
                        ['label' => 'Banners', 'icon' => 'image', 'route' => route('admin.banners.index'), 'active' => request()->routeIs('admin.banners.*')],
                        ['label' => 'Header Menus', 'icon' => 'folder-tree', 'route' => route('admin.menus.index'), 'active' => request()->routeIs('admin.menus.*')],
                        ['label' => 'Certificates', 'icon' => 'shield-check', 'route' => route('admin.certificates.index'), 'active' => request()->routeIs('admin.certificates.*')],
                        ['label' => 'Gallery', 'icon' => 'image', 'route' => route('admin.gallery.index'), 'active' => request()->routeIs('admin.gallery.*')],
                        ['label' => 'Pages', 'icon' => 'file-text', 'route' => route('admin.pages.index'), 'active' => request()->routeIs('admin.pages.*')],
                        ['label' => 'Blogs', 'icon' => 'file-text', 'route' => route('admin.blogs.index'), 'active' => request()->routeIs('admin.blogs.*')],
                        ['label' => 'Consultations', 'icon' => 'sparkles', 'route' => route('admin.bookings.index'), 'active' => request()->routeIs('admin.bookings.*')],
                        ['label' => 'Enquiries', 'icon' => 'mail', 'route' => route('admin.enquiries.index'), 'active' => request()->routeIs('admin.enquiries.*')],
                        ['label' => 'Inventory', 'icon' => 'boxes', 'route' => route('admin.inventory.index'), 'active' => request()->routeIs('admin.inventory.*')],
                        ['label' => 'Reports', 'icon' => 'bar-chart-3', 'route' => route('admin.reports.index'), 'active' => request()->routeIs('admin.reports.*')],
                        ['label' => 'Admin Users', 'icon' => 'shield-check', 'route' => route('admin.users.index'), 'active' => request()->routeIs('admin.users.*')],
                        ['label' => 'Shipping', 'icon' => 'boxes', 'route' => route('admin.shipping.index'), 'active' => request()->routeIs('admin.shipping.*')],
                        ['label' => 'Settings', 'icon' => 'settings', 'route' => route('admin.settings.index'), 'active' => request()->routeIs('admin.settings.*')],
                    ];
                @endphp

                @foreach ($navItems as $item)
                    <a
                        href="{{ $item['route'] }}"
                        class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 font-medium transition {{ $item['active'] ? 'bg-celestial text-white shadow-sm' : 'text-ink-muted hover:bg-ivory-soft hover:text-celestial' }}"
                    >
                        <i data-lucide="{{ $item['icon'] }}" class="w-4 h-4"></i>
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endforeach
            </nav>

            <div class="p-4 border-t border-ivory-deep">
                <a href="{{ route('home') }}" target="_blank" class="flex items-center justify-center gap-2 rounded-xl border border-ivory-deep px-3 py-2 text-xs font-medium text-celestial hover:bg-ivory-soft transition">
                    <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
                    View Storefront
                </a>
            </div>
        </aside>

        {{-- Main Content Shell --}}
        <div class="flex-1 flex flex-col min-w-0">
            <header class="h-16 bg-white/90 backdrop-blur border-b border-ivory-deep px-4 sm:px-6 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <button type="button" @click="sidebarOpen = true" class="lg:hidden p-2 rounded-lg hover:bg-ivory-soft">
                        <i data-lucide="menu" class="w-5 h-5"></i>
                    </button>
                    <h1 class="font-serif text-xl font-semibold text-celestial">@yield('page_title', 'Dashboard')</h1>
                </div>

                <div class="flex items-center gap-4">
                    <span class="hidden sm:inline text-xs text-ink-muted">
                        Signed in as <strong class="text-celestial">{{ auth()->user()?->name ?? 'Admin' }}</strong>
                    </span>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit" class="inline-flex items-center gap-1.5 rounded-lg border border-ivory-deep px-3 py-1.5 text-xs font-medium text-ink hover:bg-ivory-soft transition">
                            <i data-lucide="log-out" class="w-3.5 h-3.5"></i>
                            Logout
                        </button>
                    </form>
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6 lg:p-8">
                @if (session('success'))
                    <div class="mb-6 rounded-xl border border-sage-muted bg-sage/60 px-4 py-3 text-sm text-celestial">{{ session('success') }}</div>
                @endif
                @if (session('error'))
                    <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">{{ session('error') }}</div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
