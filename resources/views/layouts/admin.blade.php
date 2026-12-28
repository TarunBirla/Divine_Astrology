<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard — Crystal ऊर्जा')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-icon.png') }}?v=2">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/theme.css') }}?v=11">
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
                    <img src="{{ asset('images/newlogo.png') }}?v=2" alt="Crystal ऊर्जा" class="h-9 w-auto max-w-[140px] rounded-lg object-contain shrink-0">
                    <span class="text-[9px] font-semibold uppercase tracking-widest text-champagne-dark">Admin</span>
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
                        ['label' => 'Product Types', 'icon' => 'boxes', 'route' => route('admin.product-types.index'), 'active' => request()->routeIs('admin.product-types.*')],
                        ['label' => 'Categories', 'icon' => 'folder-tree', 'route' => route('admin.categories.index'), 'active' => request()->routeIs('admin.categories.*')],
                        ['label' => 'Shop by Meaning', 'icon' => 'sparkles', 'route' => route('admin.meanings.index'), 'active' => request()->routeIs('admin.meanings.*')],
                        ['label' => 'Crystals', 'icon' => 'hexagon', 'route' => route('admin.crystals.index'), 'active' => request()->routeIs('admin.crystals.*')],
                        ['label' => 'Gifting', 'icon' => 'gift', 'route' => route('admin.gifting.index'), 'active' => request()->routeIs('admin.gifting.*')],
                        ['label' => 'Orders', 'icon' => 'shopping-bag', 'route' => route('admin.orders.index'), 'active' => request()->routeIs('admin.orders.*')],
                        ['label' => 'Payments', 'icon' => 'wallet', 'route' => route('admin.payments.index'), 'active' => request()->routeIs('admin.payments.index') || request()->routeIs('admin.payments.show')],
                        ['label' => 'Transactions', 'icon' => 'receipt', 'route' => route('admin.payments.transactions'), 'active' => request()->routeIs('admin.payments.transactions')],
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
                        ['label' => 'Consultation Slots', 'icon' => 'clock', 'route' => route('admin.slots.index'), 'active' => request()->routeIs('admin.slots.*')],
                        ['label' => 'Subscribers', 'icon' => 'mail', 'route' => route('admin.subscribers.index'), 'active' => request()->routeIs('admin.subscribers.*')],
                        ['label' => 'Inventory', 'icon' => 'boxes', 'route' => route('admin.inventory.index'), 'active' => request()->routeIs('admin.inventory.*')],
                        ['label' => 'Reports', 'icon' => 'bar-chart-3', 'route' => route('admin.reports.index'), 'active' => request()->routeIs('admin.reports.*')],
                        ['label' => 'QR Codes', 'icon' => 'qr-code', 'route' => route('admin.qr-codes.index'), 'active' => request()->routeIs('admin.qr-codes.*')],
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

    {{-- Global Quick-View Detail Modal for Admin Tables --}}
    <div id="adminQuickViewModal"
         class="fixed inset-0 z-[100] hidden items-center justify-center bg-black/55 backdrop-blur-xs p-4"
         onclick="if (event.target === this) window.closeAdminQuickView()">
        <div class="w-full max-w-lg rounded-2xl bg-white border border-ivory-deep shadow-2xl overflow-hidden">
            <div class="flex items-start justify-between gap-4 border-b border-ivory-deep bg-ivory-soft px-6 py-4">
                <div class="min-w-0">
                    <span id="aqvBadge" class="hidden inline-block rounded-full bg-[#F4EFF7] px-2.5 py-0.5 text-[10px] font-semibold uppercase tracking-wider text-celestial mb-1"></span>
                    <h3 id="aqvTitle" class="font-serif text-xl font-semibold text-celestial truncate">Details</h3>
                    <p id="aqvSubtitle" class="hidden text-xs text-ink-muted mt-0.5"></p>
                </div>
                <button type="button" onclick="window.closeAdminQuickView()" class="rounded-lg p-1.5 text-ink-muted hover:bg-white hover:text-celestial transition" aria-label="Close modal">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                </button>
            </div>
            <div class="p-6 space-y-4 max-h-[75vh] overflow-y-auto text-sm">
                <div id="aqvImageWrap" class="hidden overflow-hidden rounded-xl border border-ivory-deep bg-ivory-soft">
                    <img id="aqvImage" src="" alt="" class="w-full max-h-64 object-contain mx-auto">
                </div>
                <dl id="aqvFields" class="grid grid-cols-1 sm:grid-cols-2 gap-3"></dl>
                <div id="aqvBodyWrap" class="hidden rounded-xl border border-ivory-deep bg-ivory-soft/60 p-3.5 text-xs leading-relaxed text-ink whitespace-pre-line"></div>
            </div>
            <div class="flex items-center justify-end gap-2 border-t border-ivory-deep bg-ivory-soft/60 px-6 py-3">
                <a id="aqvLink" href="#" target="_blank" rel="noopener noreferrer" class="hidden btn-primary !py-2 !px-4 text-xs">Open</a>
                <button type="button" onclick="window.closeAdminQuickView()" class="btn-secondary !py-2 !px-4 text-xs">Close</button>
            </div>
        </div>
    </div>

    <script>
        window.openAdminQuickViewFromEl = function (el) {
            try {
                const b64 = el.getAttribute('data-aqv') || '';
                const bytes = Uint8Array.from(atob(b64), c => c.charCodeAt(0));
                const jsonStr = new TextDecoder().decode(bytes);
                window.openAdminQuickView(JSON.parse(jsonStr));
            } catch (e) {
                console.error('Failed to open quick view', e);
            }
        };

        window.openAdminQuickView = function (data) {
            const modal = document.getElementById('adminQuickViewModal');
            document.getElementById('aqvTitle').textContent = data.title || 'Record Details';

            const sub = document.getElementById('aqvSubtitle');
            if (data.subtitle) {
                sub.textContent = data.subtitle;
                sub.classList.remove('hidden');
            } else {
                sub.classList.add('hidden');
            }

            const badge = document.getElementById('aqvBadge');
            if (data.badge) {
                badge.textContent = data.badge;
                badge.classList.remove('hidden');
            } else {
                badge.classList.add('hidden');
            }

            const imgWrap = document.getElementById('aqvImageWrap');
            const img = document.getElementById('aqvImage');
            if (data.image) {
                img.src = data.image;
                img.alt = data.title || 'Preview';
                imgWrap.classList.remove('hidden');
            } else {
                img.src = '';
                imgWrap.classList.add('hidden');
            }

            const fieldsEl = document.getElementById('aqvFields');
            fieldsEl.innerHTML = '';
            (data.fields || []).forEach(function (f) {
                const box = document.createElement('div');
                box.className = 'rounded-xl border border-ivory-deep bg-ivory-soft/45 px-3 py-2';
                const dt = document.createElement('dt');
                dt.className = 'text-[10px] font-semibold uppercase tracking-wider text-ink-subtle';
                dt.textContent = f.label || '';
                const dd = document.createElement('dd');
                dd.className = 'mt-0.5 text-xs font-medium text-ink break-words';
                dd.textContent = f.value ?? '—';
                box.appendChild(dt);
                box.appendChild(dd);
                fieldsEl.appendChild(box);
            });

            const bodyWrap = document.getElementById('aqvBodyWrap');
            if (data.body) {
                bodyWrap.textContent = data.body;
                bodyWrap.classList.remove('hidden');
            } else {
                bodyWrap.textContent = '';
                bodyWrap.classList.add('hidden');
            }

            const linkEl = document.getElementById('aqvLink');
            if (data.linkUrl) {
                linkEl.href = data.linkUrl;
                linkEl.textContent = data.linkLabel || 'Open Page';
                linkEl.classList.remove('hidden');
            } else {
                linkEl.classList.add('hidden');
            }

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        };

        window.closeAdminQuickView = function () {
            const modal = document.getElementById('adminQuickViewModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        };
    </script>

    @stack('scripts')
</body>
</html>
