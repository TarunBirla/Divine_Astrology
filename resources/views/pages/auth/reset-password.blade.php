@extends('layouts.app')

@section('title', 'Set New Password — Divine Astrology')

@section('content')
    <div class="max-w-md mx-auto px-4 py-16">
        <div class="rounded-3xl border border-ivory-deep bg-white p-8 shadow-luxury">
            <h1 class="font-serif text-3xl font-semibold text-celestial text-center">Choose New Password</h1>

            @if ($errors->any())
                <div class="mt-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-700">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('password.update') }}" class="mt-6 space-y-4">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email', $email) }}" required class="input-luxury">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">New Password</label>
                    <input type="password" name="password" required class="input-luxury">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Confirm Password</label>
                    <input type="password" name="password_confirmation" required class="input-luxury">
                </div>
                <button type="submit" class="btn-primary w-full justify-center">Update Password</button>
            </form>
        </div>
    </div>
@endsection
