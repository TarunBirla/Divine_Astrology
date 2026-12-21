@extends('layouts.app')

@section('title', 'Sign In — Crystal ऊर्जा')
@section('robots', 'noindex, nofollow')

@section('content')
    <div class="max-w-md mx-auto px-4 py-16">
        <div class="rounded-3xl border border-ivory-deep bg-white p-8 shadow-luxury">
            <h1 class="font-serif text-3xl font-semibold text-celestial text-center">Welcome Back</h1>
            <p class="mt-2 text-xs text-ink-muted text-center">Sign in to view your orders, wishlist, and saved addresses.</p>

            @if ($errors->any())
                <div class="mt-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.submit') }}" class="mt-6 space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Email Address</label>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus class="input-luxury">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Password</label>
                    <input type="password" name="password" required class="input-luxury">
                </div>
                <div class="flex items-center justify-between text-xs">
                    <label class="flex items-center gap-2 text-ink-muted">
                        <input type="checkbox" name="remember" class="rounded border-ivory-deep text-celestial focus:ring-champagne">
                        Remember me
                    </label>
                    <a href="{{ route('password.request') }}" class="text-champagne-dark hover:text-celestial">Forgot password?</a>
                </div>
                <button type="submit" class="btn-primary w-full justify-center">Sign In</button>
            </form>

            <div class="mt-6 pt-5 border-t border-ivory-deep text-center text-xs text-ink-muted">
                New to Crystal ऊर्जा?
                <a href="{{ route('register') }}" class="font-semibold text-celestial underline">Create an account</a>
            </div>
        </div>
    </div>
@endsection
