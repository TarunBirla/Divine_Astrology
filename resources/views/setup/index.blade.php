<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>Database Installer — Divine Astrology</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <script src="{{ asset('js/lucide.min.js') }}" defer></script>
    <script src="{{ asset('js/app.js') }}" defer></script>
    <script src="{{ asset('js/alpine.min.js') }}" defer></script>
</head>
<body class="min-h-screen bg-ivory py-12 px-4 flex items-center justify-center">
    <div class="w-full max-w-2xl rounded-2xl border border-ivory-deep bg-white p-8 shadow-luxury">
        <div class="flex items-center justify-between gap-4 pb-6 border-b border-ivory-deep">
            <div>
                <x-badge variant="gold">One-Time Server Installer</x-badge>
                <h1 class="mt-3 font-serif text-3xl font-semibold text-celestial">Divine Astrology Database Setup</h1>
                <p class="mt-1 text-sm text-ink-muted">Safely initialize MySQL tables, roles, store settings, and your super admin account.</p>
            </div>
        </div>

        @if (!empty($result))
            <div class="mt-6 rounded-2xl border border-sage-muted bg-sage/40 p-6">
                <h2 class="font-serif text-2xl font-semibold text-celestial">Installation Completed Successfully</h2>
                <p class="mt-2 text-sm text-ink">
                    Verified <strong>{{ $result['tables_verified'] }}</strong> core tables and seeded initial data. The <code class="px-1.5 py-0.5 rounded bg-white text-xs">/setup</code> route is now permanently locked.
                </p>
                <ul class="mt-4 space-y-1.5 text-xs text-ink-muted">
                    <li><strong>Admin Login URL:</strong> <code class="px-1.5 py-0.5 rounded bg-white">{{ route('admin.login') }}</code></li>
                    <li><strong>Admin Email:</strong> {{ $result['admin_email'] }}</li>
                    <li><strong>Admin Password:</strong> {{ !empty($result['used_default_password']) ? config('divine.installation.default_admin_password') . ' (Default — please change after login)' : 'Your chosen password' }}</li>
                    <li><strong>Storage Link:</strong> {{ $result['storage_linked'] ? 'Linked (public/storage)' : 'Skipped (create symlink manually on cPanel if needed)' }}</li>
                </ul>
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

            {{-- Environment Diagnostics --}}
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
                        <span>INSTALLATION_SECRET</span>
                        <span class="font-semibold {{ $checks['secret_configured'] ? 'text-celestial' : 'text-red-600' }}">{{ $checks['secret_configured'] ? 'Configured' : 'Missing' }}</span>
                    </div>
                    <div class="flex items-center justify-between rounded-lg bg-white px-3 py-2 border border-ivory-deep/60 sm:col-span-2">
                        <span>Application Key (APP_KEY)</span>
                        <span class="font-semibold {{ $checks['app_key_configured'] ? 'text-celestial' : 'text-red-600' }}">{{ $checks['app_key_configured'] ? 'Configured' : 'Missing (run php artisan key:generate)' }}</span>
                    </div>
                </div>
                @if (!$checks['db_connected'])
                    <p class="mt-3 text-xs text-red-700">{{ $checks['db_message'] }}</p>
                @endif
            </div>

            <form method="POST" action="{{ route('setup.run') }}" class="mt-6 space-y-4">
                @csrf
                <div>
                    <label for="installation_secret" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">
                        Installation Secret Token <span class="text-red-600">*</span>
                    </label>
                    <input id="installation_secret" name="installation_secret" type="password" required class="input-luxury" placeholder="Enter INSTALLATION_SECRET from .env">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                    <div>
                        <label for="admin_email" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">
                            Super Admin Email (Optional)
                        </label>
                        <input id="admin_email" name="admin_email" type="email" value="{{ old('admin_email', config('divine.installation.default_admin_email')) }}" class="input-luxury">
                    </div>
                    <div>
                        <label for="admin_password" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">
                            Super Admin Password (Optional)
                        </label>
                        <input id="admin_password" name="admin_password" type="password" class="input-luxury" placeholder="Min 8 chars (uses default if blank)">
                    </div>
                </div>

                <div class="pt-3 flex items-center justify-between gap-4">
                    <a href="{{ route('home') }}" class="text-xs font-medium text-ink-muted hover:text-celestial">&larr; Back to Home</a>
                    <button type="submit" class="btn-primary" {{ (!$checks['db_connected'] || !$checks['secret_configured']) ? 'disabled' : '' }}>
                        Install Database &amp; Seed Store
                    </button>
                </div>
            </form>
        @endif
    </div>
</body>
</html>
