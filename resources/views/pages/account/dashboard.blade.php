@extends('layouts.app')

@section('title', 'My Account — Divine Astrology')

@section('content')
    <div class="bg-ivory-soft border-b border-ivory-deep py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-breadcrumb :items="[['label' => 'My Account']]" />
            <h1 class="mt-4 font-serif text-4xl font-semibold text-celestial">Namaste, {{ $user->name }}</h1>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-3">
                @include('pages.account.partials.nav')
            </div>

            <div class="lg:col-span-9 space-y-8">
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="card-luxury p-5">
                        <span class="text-xs uppercase tracking-wider text-ink-muted">Total Orders</span>
                        <p class="mt-2 font-serif text-3xl font-semibold text-celestial">{{ $ordersCount }}</p>
                    </div>
                    <div class="card-luxury p-5">
                        <span class="text-xs uppercase tracking-wider text-ink-muted">Saved Addresses</span>
                        <p class="mt-2 font-serif text-3xl font-semibold text-celestial">{{ $addressesCount }}</p>
                    </div>
                    <div class="card-luxury p-5">
                        <span class="text-xs uppercase tracking-wider text-ink-muted">Wishlist Items</span>
                        <p class="mt-2 font-serif text-3xl font-semibold text-celestial">{{ $wishlistCount }}</p>
                    </div>
                </div>

                <div class="rounded-2xl border border-ivory-deep bg-white p-6 shadow-card">
                    <h2 class="font-serif text-2xl font-semibold text-celestial mb-4">Profile Details</h2>
                    <form method="POST" action="{{ route('account.profile.update') }}" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @csrf
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Full Name</label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="input-luxury">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Phone</label>
                            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="input-luxury">
                        </div>
                        <div class="sm:col-span-2">
                            <button type="submit" class="btn-primary !py-2.5">Save Profile</button>
                        </div>
                    </form>
                </div>

                @if ($recentOrders->isNotEmpty())
                    <div class="rounded-2xl border border-ivory-deep bg-white p-6 shadow-card">
                        <h2 class="font-serif text-2xl font-semibold text-celestial mb-4">Recent Orders</h2>
                        <div class="space-y-3">
                            @foreach ($recentOrders as $order)
                                <a href="{{ route('account.orders.show', $order->order_number) }}" class="flex items-center justify-between rounded-xl border border-ivory-deep p-4 hover:bg-ivory-soft/50 transition text-sm">
                                    <div>
                                        <p class="font-semibold text-celestial">{{ $order->order_number }}</p>
                                        <p class="text-xs text-ink-muted">{{ $order->created_at->format('d M Y') }} &bull; Payment: {{ ucfirst($order->payment?->status ?? 'pending') }}</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="font-semibold text-celestial">₹{{ number_format((float) $order->grand_total, 2) }}</p>
                                        <x-badge variant="sage">{{ ucfirst($order->status) }}</x-badge>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
