@extends('layouts.app')

@section('title', 'Create Account — Crystal ऊर्जा')
@section('robots', 'noindex, nofollow')

@section('content')
    <div class="max-w-md mx-auto px-4 py-16">
        <div class="rounded-3xl border border-ivory-deep bg-white p-8 shadow-luxury">
            <h1 class="font-serif text-3xl font-semibold text-celestial text-center">Create Account</h1>
            <p class="mt-2 text-xs text-ink-muted text-center">Save favorite crystals, track orders, and check out faster.</p>

            @if ($errors->any())
                <div class="mt-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('register.submit') }}" class="mt-6 space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Full Name *</label>
                    <input type="text" name="name" value="{{ old('name') }}" required class="input-luxury">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Email Address *</label>
                    <input type="email" name="email" value="{{ old('email') }}" required class="input-luxury">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Mobile / Phone Number *</label>
                    <input type="tel" name="phone" value="{{ old('phone') }}" required minlength="7" maxlength="25" placeholder="+91 98765 43210" class="input-luxury">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Password</label>
                    <input type="password" name="password" required class="input-luxury">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Confirm Password</label>
                    <input type="password" name="password_confirmation" required class="input-luxury">
                </div>
                <button type="submit" class="btn-primary w-full justify-center">Create Account</button>
            </form>

            <div class="mt-6 pt-5 border-t border-ivory-deep text-center text-xs text-ink-muted">
                Already have an account?
                <a href="{{ route('login') }}" class="font-semibold text-celestial underline">Sign in</a>
            </div>
        </div>
    </div>
@endsection
