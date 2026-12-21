@extends('layouts.app')

@section('title', 'Shopping Bag — Crystal ऊर्जा')
@section('robots', 'noindex, nofollow')

@section('content')
    @php $symbol = config('divine.currency_symbol', '₹'); @endphp

    <div class="bg-ivory-soft border-b border-ivory-deep py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-breadcrumb :items="[['label' => 'Shopping Bag']]" />
            <h1 class="mt-4 font-serif text-4xl font-semibold text-celestial">Your Sacred Bag</h1>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        @if ($errors->any())
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                {{ $errors->first() }}
            </div>
        @endif

        @if ($summary['items']->isEmpty())
            <x-empty-state
                icon="shopping-bag"
                title="Your bag is empty"
                message="Discover handcrafted crystal bracelets, Rudraksha malas, and meaningful gifts."
                actionLabel="Explore Shop"
                :actionUrl="route('shop')"
            />
        @else
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
                {{-- Items List --}}
                <div class="lg:col-span-8 space-y-4">
                    @foreach ($summary['items'] as $item)
                        <div class="card-luxury p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div class="flex items-center gap-4">
                                <div class="h-20 w-20 rounded-xl bg-ivory-soft overflow-hidden shrink-0 flex items-center justify-center text-champagne-dark">
                                    @if ($item->product->primaryImage?->url)
                                        @php $cartThumb = $item->product->primaryImage->thumb_url ?: $item->product->primaryImage->url; @endphp
                                        <img src="{{ $cartThumb }}" width="80" height="80" alt="{{ $item->product->name }}" class="h-full w-full object-cover">
                                    @else
                                        <i data-lucide="sparkles" class="w-6 h-6"></i>
                                    @endif
                                </div>
                                <div>
                                    <a href="{{ route('product.show', $item->product->slug) }}" class="font-serif text-xl font-semibold text-celestial hover:text-champagne-dark">
                                        {{ $item->product->name }}
                                    </a>
                                    @if ($item->variant)
                                        <p class="text-xs text-ink-muted mt-0.5">{{ $item->variant->name }} &bull; SKU: {{ $item->variant->sku }}</p>
                                    @else
                                        <p class="text-xs text-ink-muted mt-0.5">SKU: {{ $item->product->sku }}</p>
                                    @endif
                                    <p class="mt-1 text-sm font-semibold text-celestial">{{ $symbol }}{{ number_format($item->live_unit_price, 0) }} each</p>
                                </div>
                            </div>

                            <div class="flex items-center justify-between sm:justify-end gap-4">
                                <form method="POST" action="{{ route('cart.items.update', $item->id) }}" class="flex items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="50" class="input-luxury !w-20 !py-1.5 text-center">
                                    <button type="submit" class="btn-secondary !px-3 !py-1.5 text-xs">Update</button>
                                </form>

                                <div class="text-right min-w-[80px]">
                                    <p class="font-semibold text-celestial">{{ $symbol }}{{ number_format($item->live_line_total, 0) }}</p>
                                </div>

                                <form method="POST" action="{{ route('cart.items.remove', $item->id) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 text-ink-subtle hover:text-red-600 transition" title="Remove">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Order Summary & Coupon --}}
                <aside class="lg:col-span-4 rounded-2xl border border-ivory-deep bg-white p-6 shadow-card space-y-6">
                    <h2 class="font-serif text-2xl font-semibold text-celestial">Order Summary</h2>

                    @if ($summary['coupon'])
                        <div class="rounded-xl border border-sage-muted bg-sage/40 px-4 py-3 flex items-center justify-between gap-2 text-xs">
                            <div>
                                <span class="font-semibold text-celestial">Coupon Applied: {{ $summary['coupon']->code }}</span>
                                <p class="text-ink-muted">Saving {{ $symbol }}{{ number_format($summary['discount_total'], 0) }}</p>
                            </div>
                            <form method="POST" action="{{ route('cart.coupon.remove') }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 font-semibold hover:underline">Remove</button>
                            </form>
                        </div>
                    @else
                        <form method="POST" action="{{ route('cart.coupon.apply') }}" class="flex gap-2">
                            @csrf
                            <input type="text" name="coupon_code" placeholder="Coupon code (e.g. DIVINE10)" class="input-luxury !py-2">
                            <button type="submit" class="btn-secondary !px-4 !py-2">Apply</button>
                        </form>
                    @endif

                    <div class="space-y-2.5 text-sm border-t border-ivory-deep pt-4">
                        <div class="flex justify-between text-ink-muted">
                            <span>Subtotal</span>
                            <span class="font-medium text-ink">{{ $symbol }}{{ number_format($summary['subtotal'], 2) }}</span>
                        </div>
                        @if ($summary['discount_total'] > 0)
                            <div class="flex justify-between text-celestial">
                                <span>Discount</span>
                                <span>-{{ $symbol }}{{ number_format($summary['discount_total'], 2) }}</span>
                            </div>
                        @endif
                        <div class="flex justify-between text-ink-muted">
                            <span>Estimated Shipping</span>
                            <span>{{ $summary['shipping_total'] > 0 ? $symbol . number_format($summary['shipping_total'], 2) : 'Free' }}</span>
                        </div>
                        @if ($summary['tax_total'] > 0)
                            <div class="flex justify-between text-ink-muted">
                                <span>Tax</span>
                                <span>{{ $symbol }}{{ number_format($summary['tax_total'], 2) }}</span>
                            </div>
                        @endif
                        <div class="flex justify-between text-base font-semibold text-celestial pt-3 border-t border-ivory-deep">
                            <span>Total</span>
                            <span>{{ $symbol }}{{ number_format($summary['grand_total'], 2) }}</span>
                        </div>
                    </div>

                    <a href="{{ route('checkout.index') }}" class="btn-primary w-full justify-center">
                        Proceed to Checkout &rarr;
                    </a>
                </aside>
            </div>
        @endif
    </div>
@endsection
