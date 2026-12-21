<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Sign In — Crystal ऊर्जा</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-icon.png') }}?v=2">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/theme.css') }}">
    <script src="{{ asset('js/lucide.min.js') }}" defer></script>
    <script src="{{ asset('js/app.js') }}" defer></script>
    <script src="{{ asset('js/alpine.min.js') }}" defer></script>
</head>
<body class="min-h-screen bg-ivory flex items-center justify-center p-4">
    <div class="w-full max-w-md rounded-2xl border border-ivory-deep bg-white p-8 shadow-luxury">
        <div class="text-center">
            <img src="{{ asset('images/newlogo.png') }}?v=2" alt="Crystal ऊर्जा" class="mx-auto h-14 w-auto rounded-xl object-contain">
            <h1 class="mt-4 font-serif text-3xl font-semibold text-celestial">Admin Console</h1>
            <p class="mt-1 text-sm text-ink-muted">Sign in to manage Crystal ऊर्जा</p>
        </div>

        @if ($errors->any())
            <div class="mt-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.submit') }}" class="mt-6 space-y-4">
            @csrf
            <div>
                <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Email Address</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus class="input-luxury" placeholder="admin@divineastrology.com">
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">Password</label>
                <input id="password" name="password" type="password" required class="input-luxury" placeholder="••••••••">
            </div>

            <label class="flex items-center gap-2 text-xs text-ink-muted">
                <input type="checkbox" name="remember" class="rounded border-ivory-deep text-celestial focus:ring-champagne">
                Keep me signed in
            </label>

            <button type="submit" class="btn-primary w-full justify-center">Sign In to Dashboard</button>
        </form>

        <div class="mt-6 pt-5 border-t border-ivory-deep text-center">
            <a href="{{ route('home') }}" class="text-xs font-medium text-champagne-dark hover:text-celestial">&larr; Return to Storefront</a>
        </div>
    </div>
</body>
</html>
