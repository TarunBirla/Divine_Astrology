<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>Database Upgrade — Crystal ऊर्जा</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-icon.png') }}?v=2">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/theme.css') }}">
</head>
<body class="min-h-screen bg-ivory py-12 px-4 flex items-center justify-center">
    <div class="w-full max-w-2xl rounded-2xl border border-ivory-deep bg-white p-8 shadow-luxury">
        <div class="pb-6 border-b border-ivory-deep">
            <x-badge variant="gold">Non-Destructive Database Sync</x-badge>
            <h1 class="mt-3 font-serif text-3xl font-semibold text-celestial">Crystal ऊर्जा Schema &amp; Data Upgrade</h1>
            <p class="mt-1 text-sm text-ink-muted">Adds new tables and showcase records safely while keeping all existing live data untouched.</p>
        </div>

        @if (!empty($result))
            <div class="mt-6 rounded-2xl border border-sage-muted bg-sage/40 p-6">
                <h2 class="font-serif text-2xl font-semibold text-celestial">Tables Updated &amp; Data Pushed Successfully</h2>
                <p class="mt-2 text-xs text-ink-muted">{{ $result['migration_output'] }}</p>

                <div class="mt-5 grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                    <div class="rounded-xl border border-ivory-deep bg-white p-3.5">
                        <span class="block text-[10px] uppercase tracking-wider text-ink-subtle font-semibold">Certificates Table</span>
                        <span class="mt-1 block text-lg font-semibold text-celestial">{{ $result['certificates_count'] }} Records Active</span>
                    </div>
                    <div class="rounded-xl border border-ivory-deep bg-white p-3.5">
                        <span class="block text-[10px] uppercase tracking-wider text-ink-subtle font-semibold">Gallery Items Table</span>
                        <span class="mt-1 block text-lg font-semibold text-celestial">{{ $result['gallery_count'] }} Photos Active</span>
                    </div>
                    <div class="rounded-xl border border-ivory-deep bg-white p-3.5">
                        <span class="block text-[10px] uppercase tracking-wider text-ink-subtle font-semibold">Crystals Guide Synced</span>
                        <span class="mt-1 block text-lg font-semibold text-celestial">{{ $result['crystals_count'] ?? 0 }} Crystals Active</span>
                    </div>
                    <div class="rounded-xl border border-ivory-deep bg-white p-3.5">
                        <span class="block text-[10px] uppercase tracking-wider text-ink-subtle font-semibold">Header Menus &amp; Dropdowns</span>
                        <span class="mt-1 block text-lg font-semibold text-celestial">{{ $result['navigation_roots_count'] ?? 0 }} Menus &bull; {{ $result['navigation_items_count'] ?? 0 }} Links</span>
                    </div>
                    <div class="rounded-xl border border-ivory-deep bg-white p-3.5">
                        <span class="block text-[10px] uppercase tracking-wider text-ink-subtle font-semibold">Products &amp; Photos Synced</span>
                        <span class="mt-1 block text-lg font-semibold text-celestial">{{ $result['products_count'] ?? 0 }} Products &bull; {{ $result['variants_count'] ?? 0 }} Variants &bull; {{ $result['product_images_count'] ?? 0 }} Images</span>
                    </div>
                    <div class="rounded-xl border border-ivory-deep bg-white p-3.5">
                        <span class="block text-[10px] uppercase tracking-wider text-ink-subtle font-semibold">Consultation Slots (50m • ₹1,100)</span>
                        <span class="mt-1 block text-sm font-semibold text-ink">{{ $result['slots_count'] ?? 0 }} Slots Active &bull; {{ $result['bookings_count'] }} Bookings</span>
                    </div>
                    <div class="sm:col-span-2 rounded-xl border border-ivory-deep bg-white p-3.5">
                        <span class="block text-[10px] uppercase tracking-wider text-ink-subtle font-semibold">Chatbot Tables Synced (7 Tables)</span>
                        <span class="mt-1 block text-sm font-semibold text-celestial">{{ $result['chatbot_intents_count'] ?? 0 }} Intents &bull; {{ $result['chatbot_intentions_count'] ?? 0 }} Intentions &bull; {{ $result['chatbot_faqs_count'] ?? 0 }} FAQs</span>
                    </div>
                    <div class="sm:col-span-2 rounded-xl border border-ivory-deep bg-white p-3.5">
                        <span class="block text-[10px] uppercase tracking-wider text-ink-subtle font-semibold">Existing Data Preserved</span>
                        <span class="mt-1 block text-xs font-medium text-ink">
                            {{ $result['products_preserved'] }} Products &bull; {{ $result['orders_preserved'] }} Orders &bull; {{ $result['users_preserved'] }} Users &bull; {{ $result['enquiries_preserved'] }} Enquiries
                        </span>
                    </div>
                </div>

                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="{{ route('crystals.index') }}" class="btn-primary text-xs">View 30 Crystals Guide</a>
                    <a href="{{ route('certificates.index') }}" class="btn-secondary text-xs">View Certificates</a>
                    <a href="{{ route('gallery.index') }}" class="btn-secondary text-xs">View Gallery</a>
                    <a href="{{ route('admin.bookings.index') }}" class="btn-secondary text-xs">Admin Bookings</a>
                </div>
            </div>
        @else
            <div class="mt-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                {{ $errorMessage ?? 'Unable to complete database upgrade.' }}
            </div>
        @endif
    </div>
</body>
</html>
