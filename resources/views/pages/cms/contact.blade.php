@extends('layouts.app')

@section('title', 'Contact Us — Divine Astrology')

@section('content')
    <div class="bg-ivory-soft border-b border-ivory-deep py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-breadcrumb :items="[['label' => 'Contact Us']]" />
            <h1 class="mt-4 font-serif text-4xl sm:text-5xl font-semibold text-celestial">Contact Divine Astrology</h1>
            <p class="mt-2 text-sm sm:text-base text-ink-muted">Have a question about crystals, orders, or bespoke gifting? We are here to assist.</p>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            <div class="lg:col-span-5 space-y-5">
                <div class="card-luxury p-6">
                    <h2 class="font-serif text-2xl font-semibold text-celestial">Reach Our Sanctuary</h2>
                    <div class="mt-5 space-y-4 text-sm text-ink-muted">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-champagne-dark">Email</p>
                            <p class="mt-0.5 text-celestial font-medium">{{ $supportEmail }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-champagne-dark">Phone / WhatsApp</p>
                            <p class="mt-0.5 text-celestial font-medium">{{ $supportPhone }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-champagne-dark">Studios</p>
                            <p class="mt-0.5 text-celestial font-medium">{{ $storeAddress }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-7 card-luxury p-8">
                <h2 class="font-serif text-2xl font-semibold text-celestial mb-5">Send a Message</h2>

                @if ($errors->any())
                    <div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">{{ $errors->first() }}</div>
                @endif

                <form method="POST" action="{{ route('contact.submit') }}" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Full Name *</label>
                        <input type="text" name="name" value="{{ old('name') }}" required class="input-luxury">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Email *</label>
                        <input type="email" name="email" value="{{ old('email') }}" required class="input-luxury">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Phone</label>
                        <input type="text" name="phone" value="{{ old('phone') }}" class="input-luxury">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Subject *</label>
                        <input type="text" name="subject" value="{{ old('subject') }}" required class="input-luxury">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Message *</label>
                        <textarea name="message" rows="4" required class="input-luxury">{{ old('message') }}</textarea>
                    </div>
                    <div class="sm:col-span-2">
                        <button type="submit" class="btn-primary">Send Enquiry</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
