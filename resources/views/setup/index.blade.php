<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>Database Installer — Crystal ऊर्जा</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-icon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/theme.css') }}">
    <script src="{{ asset('js/lucide.min.js') }}" defer></script>
    <script src="{{ asset('js/app.js') }}" defer></script>
    <script src="{{ asset('js/alpine.min.js') }}" defer></script>
</head>
<body class="min-h-screen bg-ivory py-12 px-4 flex items-center justify-center">
    <div class="w-full max-w-2xl rounded-2xl border border-ivory-deep bg-white p-8 shadow-luxury">
        <div class="pb-6 border-b border-ivory-deep">
            <x-badge variant="gold">One-Time Server Installer</x-badge>
            <h1 class="mt-3 font-serif text-3xl font-semibold text-celestial">Crystal ऊर्जा Database Setup</h1>
            <p class="mt-1 text-sm text-ink-muted">Automatic MySQL schema, roles, store settings, catalog, and super admin setup.</p>
        </div>

        @if (!empty($result))
            <div class="mt-6 rounded-2xl border border-sage-muted bg-sage/40 p-6">
                <h2 class="font-serif text-2xl font-semibold text-celestial">Database Created &amp; Seeded Successfully</h2>
                <p class="mt-2 text-sm text-ink">
                    Verified <strong>{{ $result['tables_verified'] }}</strong> core tables and seeded all initial store data. This <code class="px-1.5 py-0.5 rounded bg-white text-xs">/setup</code> route is now permanently locked (<code class="px-1.5 py-0.5 rounded bg-white text-xs">404</code>).
                </p>

                <div class="mt-5 rounded-xl border border-ivory-deep bg-white p-4 space-y-2 text-xs text-ink">
                    <div><strong>Admin Login URL:</strong> <a href="{{ route('admin.login') }}" class="text-celestial underline">{{ route('admin.login') }}</a></div>
                    <div><strong>Admin Email:</strong> <code class="px-1.5 py-0.5 rounded bg-ivory-soft">{{ $result['admin_email'] }}</code></div>
                    <div><strong>Admin Password:</strong> <code class="px-1.5 py-0.5 rounded bg-ivory-soft">{{ config('divine.installation.default_admin_password') }}</code> <span class="text-ink-muted">(Please change after first login)</span></div>
                    <div><strong>Storage Link:</strong> {{ $result['storage_linked'] ? 'Linked (public/storage)' : 'Skipped (create symlink manually on cPanel if needed)' }}</div>
                </div>

                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="{{ route('admin.login') }}" class="btn-primary">Go to Admin Login</a>
                    <a href="{{ route('home') }}" class="btn-secondary">Visit Storefront</a>
                </div>
            </div>
        @else
            @if (!empty($errorMessage))
                <div class="mt-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    {{ $errorMessage }}
                </div>
            @endif

            <div class="mt-6 rounded-xl border border-ivory-deep bg-ivory-soft/60 p-5">
                <h2 class="text-xs font-semibold uppercase tracking-wider text-champagne-dark mb-3">Environment Checks</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 text-xs">
                    <div class="flex items-center justify-between rounded-lg bg-white px-3 py-2 border border-ivory-deep/60">
                        <span>PHP Version ({{ $checks['php_version'] }})</span>
                        <span class="font-semibold {{ $checks['php_ok'] ? 'text-celestial' : 'text-red-600' }}">{{ $checks['php_ok'] ? 'OK' : 'Fail' }}</span>
                    </div>
                    <div class="flex items-center justify-between rounded-lg bg-white px-3 py-2 border border-ivory-deep/60">
                        <span>Database</span>
                        <span class="font-semibold {{ $checks['db_connected'] ? 'text-celestial' : 'text-red-600' }}">{{ $checks['db_connected'] ? 'Connected' : 'Error' }}</span>
                    </div>
                    <div class="flex items-center justify-between rounded-lg bg-white px-3 py-2 border border-ivory-deep/60">
                        <span>Storage Writable</span>
                        <span class="font-semibold {{ $checks['storage_writable'] ? 'text-celestial' : 'text-red-600' }}">{{ $checks['storage_writable'] ? 'OK' : 'Fail' }}</span>
                    </div>
                    <div class="flex items-center justify-between rounded-lg bg-white px-3 py-2 border border-ivory-deep/60">
                        <span>Application Key (APP_KEY)</span>
                        <span class="font-semibold {{ $checks['app_key_configured'] ? 'text-celestial' : 'text-red-600' }}">{{ $checks['app_key_configured'] ? 'Configured' : 'Missing' }}</span>
                    </div>
                </div>
                @if (!$checks['db_connected'])
                    <p class="mt-3 text-xs text-red-700">{{ $checks['db_message'] }}</p>
                @endif
            </div>

            <div class="mt-6 flex items-center justify-between">
                <a href="{{ route('home') }}" class="text-xs font-medium text-ink-muted hover:text-celestial">&larr; Back to Home</a>
                <a href="{{ route('setup.index') }}" class="btn-primary">Retry Setup</a>
            </div>
        @endif
    </div>
</body>
</html>
