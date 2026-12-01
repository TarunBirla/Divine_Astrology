@extends('layouts.app')

@section('title', 'My Orders — Divine Astrology')

@section('content')
    <div class="bg-ivory-soft border-b border-ivory-deep py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-breadcrumb :items="[['label' => 'My Account', 'url' => route('account.dashboard')], ['label' => 'Orders']]" />
            <h1 class="mt-4 font-serif text-4xl font-semibold text-celestial">Order History</h1>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-3">@include('pages.account.partials.nav')</div>
            <div class="lg:col-span-9 space-y-4">
                @if ($orders->isNotEmpty())
                    @foreach ($orders as $order)
                        <a href="{{ route('account.orders.show', $order->order_number) }}" class="card-luxury p-5 flex flex-wrap items-center justify-between gap-4">
                            <div>
                                <p class="font-serif text-xl font-semibold text-celestial">{{ $order->order_number }}</p>
                                <p class="text-xs text-ink-muted mt-1">Placed {{ $order->created_at->format('d M Y, h:i A') }} &bull; {{ $order->items->count() }} item(s)</p>
                            </div>
                            <div class="text-right">
                                <p class="font-semibold text-celestial">₹{{ number_format((float) $order->grand_total, 2) }}</p>
                                <div class="mt-1 flex gap-2 justify-end">
                                    <x-badge variant="sage">{{ ucfirst($order->status) }}</x-badge>
                                    <x-badge variant="gold">Pay: {{ ucfirst($order->payment?->status ?? 'pending') }}</x-badge>
                                </div>
                            </div>
                        </a>
                    @endforeach
                    <x-pagination :paginator="$orders" />
                @else
                    <x-empty-state icon="shopping-bag" title="No orders yet" message="Your order history will appear here once you place an order." actionLabel="Shop Crystals" :actionUrl="route('shop')" />
                @endif
            </div>
        </div>
    </div>
@endsection
