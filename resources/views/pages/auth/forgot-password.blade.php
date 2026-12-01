@extends('layouts.app')

@section('title', 'Forgot Password — Divine Astrology')

@section('content')
    <div class="max-w-md mx-auto px-4 py-16">
        <div class="rounded-3xl border border-ivory-deep bg-white p-8 shadow-luxury">
            <h1 class="font-serif text-3xl font-semibold text-celestial text-center">Reset Password</h1>
            <p class="mt-2 text-xs text-ink-muted text-center">Enter your email address and we'll send you a reset link.</p>

            @if ($errors->any())
                <div class="mt-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-700">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('password.email') }}" class="mt-6 space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Email Address</label>
                    <input type="email" name="email" value="{{ old('email') }}" required class="input-luxury">
                </div>
                <button type="submit" class="btn-primary w-full justify-center">Send Reset Link</button>
            </form>
        </div>
    </div>
@endsection
