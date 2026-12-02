@extends('layouts.app')

@section('title', 'Order Confirmed — Divine Astrology')

@section('content')
    @php $symbol = config('divine.currency_symbol', '₹'); @endphp

    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="rounded-3xl border border-ivory-deep bg-white p-8 sm:p-12 shadow-luxury">
            <div class="text-center">
                <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-sage text-celestial">
                    <i data-lucide="check" class="w-7 h-7"></i>
                </span>
                <x-badge variant="gold" class="mt-4">Order Placed</x-badge>
                <h1 class="mt-3 font-serif text-4xl font-semibold text-celestial">Thank You, {{ $order->customer_name }}</h1>
                <p class="mt-2 text-sm text-ink-muted">
                    Your order <strong class="text-celestial">{{ $order->order_number }}</strong> has been recorded.
                </p>
            </div>

            <div class="mt-8 grid grid-cols-1 sm:grid-cols-3 gap-4 rounded-2xl border border-ivory-deep bg-ivory-soft/60 p-5 text-xs">
                <div>
                    <span class="text-ink-muted uppercase tracking-wider">Order Status</span>
                    <p class="mt-1 font-semibold text-celestial capitalize">{{ $order->status }}</p>
                </div>
                <div>
                    <span class="text-ink-muted uppercase tracking-wider">Payment Method</span>
                    <p class="mt-1 font-semibold text-celestial uppercase">{{ str_replace('_', ' ', $order->payment?->payment_method ?? 'cod') }}</p>
                </div>
                <div>
                    <span class="text-ink-muted uppercase tracking-wider">Payment Status</span>
                    <p class="mt-1 font-semibold text-champagne-dark capitalize">{{ $order->payment?->status ?? 'pending' }}</p>
                </div>
            </div>

            <div class="mt-8 space-y-3 border-t border-ivory-deep pt-6">
                <h2 class="font-serif text-xl font-semibold text-celestial">Items Summary</h2>
                @foreach ($order->items as $item)
                    <div class="flex justify-between text-sm py-2 border-b border-ivory-deep/50">
                        <div>
                            <span class="font-medium text-celestial">{{ $item->product_name }}</span>
                            <span class="text-xs text-ink-muted"> &times; {{ $item->quantity }}</span>
                            @if ($item->variant_name)
                                <p class="text-xs text-ink-subtle">{{ $item->variant_name }}</p>
                            @endif
                        </div>
                        <span class="font-semibold text-celestial">{{ $symbol }}{{ number_format((float) $item->line_total, 2) }}</span>
                    </div>
                @endforeach

                <div class="pt-3 space-y-1.5 text-sm">
                    <div class="flex justify-between text-ink-muted"><span>Subtotal</span><span>{{ $symbol }}{{ number_format((float) $order->subtotal, 2) }}</span></div>
                    @if ($order->discount_total > 0)
                        <div class="flex justify-between text-celestial"><span>Discount</span><span>-{{ $symbol }}{{ number_format((float) $order->discount_total, 2) }}</span></div>
                    @endif
                    <div class="flex justify-between text-ink-muted"><span>Shipping</span><span>{{ $order->shipping_total > 0 ? $symbol . number_format((float) $order->shipping_total, 2) : 'Free' }}</span></div>
                    <div class="flex justify-between text-base font-semibold text-celestial pt-2 border-t border-ivory-deep">
                        <span>Total</span>
                        <span>{{ $symbol }}{{ number_format((float) $order->grand_total, 2) }}</span>
                    </div>
                </div>
            </div>

            @if ($reg = session('guest_auto_registered'))
                <div class="mt-6 rounded-2xl border border-[#C8A46B]/50 bg-lavender-band/70 p-5 text-xs text-ink space-y-2">
                    <div class="flex items-center gap-2 text-celestial font-semibold text-sm">
                        <i data-lucide="user" class="w-4 h-4 text-[#A68249]"></i>
                        Your Customer Account Has Been Created
                    </div>
                    <p class="text-ink-muted">Use these credentials anytime to log in and view all your orders in <strong>My Orders</strong>:</p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
                        <div class="rounded-lg bg-white border border-ivory-deep px-3 py-2">
                            <span class="block text-[10px] uppercase tracking-wider text-ink-subtle">Login Email</span>
                            <span class="font-mono font-semibold text-celestial">{{ $reg['email'] }}</span>
                        </div>
                        <div class="rounded-lg bg-white border border-ivory-deep px-3 py-2">
                            <span class="block text-[10px] uppercase tracking-wider text-ink-subtle">Password</span>
                            <span class="font-mono font-semibold text-celestial">
                                {{ !empty($reg['is_custom_password']) ? 'Custom password set at checkout' : $reg['password'] }}
                            </span>
                        </div>
                    </div>
                </div>
            @elseif ($linked = session('existing_account_linked'))
                <div class="mt-6 rounded-2xl border border-ivory-deep bg-lavender-band/60 p-4 text-xs text-ink-muted">
                    This order has been linked to your existing account (<strong class="text-celestial">{{ $linked['email'] }}</strong>). <a href="{{ route('login') }}" class="font-semibold text-celestial underline">Sign in</a> to view your full order history.
                </div>
            @endif

            <div class="mt-8 rounded-xl border border-ivory-deep bg-ivory/80 p-4 text-xs text-ink-muted">
                <strong>Save Your Order Tracking Link:</strong>
                <div class="mt-1 break-all text-celestial">
                    <a href="{{ route('order.track', ['token' => $order->tracking_token]) }}" class="underline">
                        {{ route('order.track', ['token' => $order->tracking_token]) }}
                    </a>
                </div>
            </div>

            <div class="mt-8 flex flex-wrap justify-center gap-3">
                <a href="{{ route('order.track', ['token' => $order->tracking_token]) }}" class="btn-primary">Track Order Status</a>
                <a href="{{ route('shop') }}" class="btn-secondary">Continue Shopping</a>
            </div>
        </div>
    </div>
@endsection
