@extends('layouts.app')

@section('title', 'Track Your Order — Crystal ऊर्जा')

@section('content')
    @php $symbol = config('divine.currency_symbol', '₹'); @endphp

    <div class="bg-ivory-soft border-b border-ivory-deep py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-breadcrumb :items="[['label' => 'Track Order']]" />
            <h1 class="mt-4 font-serif text-4xl font-semibold text-celestial">Track Your Order</h1>
            <p class="mt-2 text-sm text-ink-muted">Enter your Order Number and Email or Mobile Number to view live status.</p>
        </div>
    </div>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-8">
        <form method="POST" action="{{ route('order.track.search') }}" class="rounded-2xl border border-ivory-deep bg-white p-6 shadow-card grid grid-cols-1 sm:grid-cols-3 gap-4 items-end">
            @csrf
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Order Number *</label>
                <input type="text" name="order_number" value="{{ old('order_number', $order?->order_number) }}" required class="input-luxury" placeholder="DA-20261201-XXXXXX">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Email or Phone *</label>
                <input type="text" name="contact" value="{{ old('contact') }}" required class="input-luxury" placeholder="you@example.com">
            </div>
            <button type="submit" class="btn-primary justify-center">Track Order</button>
        </form>

        @if ($searched && !$order)
            <x-empty-state icon="search" title="Order not found" message="Please verify your order number and matching email or mobile number." />
        @elseif ($order)
            <div class="rounded-2xl border border-ivory-deep bg-white p-6 sm:p-8 shadow-luxury space-y-6">
                <div class="flex flex-wrap items-center justify-between gap-4 pb-4 border-b border-ivory-deep">
                    <div>
                        <span class="text-xs text-ink-muted">Order Number</span>
                        <h2 class="font-serif text-2xl font-semibold text-celestial">{{ $order->order_number }}</h2>
                    </div>
                    <div class="flex gap-2">
                        <x-badge variant="celestial">Order: {{ ucfirst($order->status) }}</x-badge>
                        <x-badge variant="gold">Payment: {{ ucfirst($order->payment?->status ?? 'pending') }}</x-badge>
                    </div>
                </div>

                @if ($order->tracking_number || $order->delhivery_waybill)
                    @php $awb = $order->delhivery_waybill ?: $order->tracking_number; @endphp
                    <div class="rounded-xl bg-sage/40 border border-sage-muted p-4 text-sm text-celestial space-y-1.5">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <strong>Courier:</strong> {{ $order->courier_name ?: 'Delhivery Express' }} &bull;
                                <strong>Waybill / Tracking ID:</strong> <span class="font-mono">{{ $awb }}</span>
                            </div>
                            <a href="https://www.delhivery.com/track-v2/package/{{ urlencode($awb) }}" target="_blank" rel="noopener" class="text-xs font-semibold underline text-celestial">
                                Live Delhivery Tracking &rarr;
                            </a>
                        </div>
                        @if ($order->delhivery_status || $order->delhivery_last_location)
                            <p class="text-xs text-ink-muted">
                                <strong>Shipment Status:</strong> {{ $order->delhivery_status ?: 'Manifested' }}
                                @if ($order->delhivery_last_location) &bull; Location: {{ $order->delhivery_last_location }} @endif
                            </p>
                        @endif
                    </div>
                @endif

                <div class="space-y-2 text-sm">
                    @foreach ($order->items as $item)
                        <div class="flex justify-between py-2 border-b border-ivory-deep/50">
                            <span>{{ $item->product_name }} &times; {{ $item->quantity }}</span>
                            <span class="font-semibold">{{ $symbol }}{{ number_format((float) $item->line_total, 2) }}</span>
                        </div>
                    @endforeach
                    <div class="flex justify-between pt-3 font-semibold text-celestial text-base">
                        <span>Grand Total</span>
                        <span>{{ $symbol }}{{ number_format((float) $order->grand_total, 2) }}</span>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection
