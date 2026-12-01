@extends('layouts.app')

@section('title', 'Order ' . $order->order_number . ' — Divine Astrology')

@section('content')
    <div class="bg-ivory-soft border-b border-ivory-deep py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-breadcrumb :items="[['label' => 'My Account', 'url' => route('account.dashboard')], ['label' => 'Orders', 'url' => route('account.orders')], ['label' => $order->order_number]]" />
            <h1 class="mt-4 font-serif text-4xl font-semibold text-celestial">Order {{ $order->order_number }}</h1>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-3">@include('pages.account.partials.nav')</div>
            <div class="lg:col-span-9 rounded-2xl border border-ivory-deep bg-white p-6 sm:p-8 shadow-card space-y-6">
                <div class="flex flex-wrap justify-between gap-4 pb-4 border-b border-ivory-deep">
                    <div class="text-sm text-ink-muted">
                        <p><strong class="text-celestial">Shipping to:</strong> {{ $order->customer_name }} ({{ $order->customer_phone }})</p>
                        <p>{{ $order->shipping_address_line_1 }}, {{ $order->shipping_city }}, {{ $order->shipping_state }} - {{ $order->shipping_postal_code }}</p>
                    </div>
                    <div class="flex gap-2 items-start">
                        <x-badge variant="celestial">{{ ucfirst($order->status) }}</x-badge>
                        <x-badge variant="gold">Payment: {{ ucfirst($order->payment?->status ?? 'pending') }}</x-badge>
                    </div>
                </div>

                @if ($order->tracking_number)
                    <div class="rounded-xl border border-sage-muted bg-sage/35 px-4 py-3 text-xs text-celestial">
                        <strong>Courier:</strong> {{ $order->courier_name ?: 'Standard Courier' }} &bull;
                        <strong>Tracking ID:</strong> {{ $order->tracking_number }}
                    </div>
                @endif

                <div class="space-y-3">
                    @foreach ($order->items as $item)
                        <div class="flex justify-between text-sm py-2 border-b border-ivory-deep/50">
                            <div>
                                <p class="font-semibold text-celestial">{{ $item->product_name }}</p>
                                <p class="text-xs text-ink-muted">SKU: {{ $item->sku }} &bull; Qty: {{ $item->quantity }}</p>
                            </div>
                            <span class="font-semibold">₹{{ number_format((float) $item->line_total, 2) }}</span>
                        </div>
                    @endforeach
                </div>

                <div class="text-sm space-y-1.5 pt-2">
                    <div class="flex justify-between text-ink-muted"><span>Subtotal</span><span>₹{{ number_format((float) $order->subtotal, 2) }}</span></div>
                    <div class="flex justify-between text-ink-muted"><span>Discount</span><span>-₹{{ number_format((float) $order->discount_total, 2) }}</span></div>
                    <div class="flex justify-between text-ink-muted"><span>Shipping</span><span>₹{{ number_format((float) $order->shipping_total, 2) }}</span></div>
                    <div class="flex justify-between font-semibold text-base text-celestial pt-2 border-t border-ivory-deep">
                        <span>Grand Total</span>
                        <span>₹{{ number_format((float) $order->grand_total, 2) }}</span>
                    </div>
                </div>

                @if ($order->status === 'pending')
                    <div class="pt-4 border-t border-ivory-deep flex justify-end">
                        <form method="POST" action="{{ route('account.orders.cancel', $order->order_number) }}" onsubmit="return confirm('Cancel this pending order?')">
                            @csrf
                            <button type="submit" class="rounded-full border border-red-200 bg-red-50 px-5 py-2 text-xs font-semibold text-red-700 hover:bg-red-100 transition">
                                Cancel Pending Order
                            </button>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
