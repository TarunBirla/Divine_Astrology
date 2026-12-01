@extends('layouts.admin')

@section('title', 'Order ' . $order->order_number . ' — Admin')
@section('page_title', 'Order ' . $order->order_number)

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <div class="lg:col-span-8 space-y-6">
            <div class="card-luxury p-6 space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-4 pb-4 border-b border-ivory-deep">
                    <div>
                        <h2 class="font-serif text-2xl font-semibold text-celestial">{{ $order->order_number }}</h2>
                        <p class="text-xs text-ink-muted">Placed {{ $order->created_at->format('d M Y, h:i A') }} &bull; {{ $order->is_guest ? 'Guest Checkout' : 'Registered Customer' }}</p>
                    </div>
                    <a href="{{ route('admin.orders.invoice', $order) }}" target="_blank" class="btn-secondary !py-2 !px-4 text-xs">Print Invoice</a>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div>
                        <p class="text-xs uppercase text-ink-muted font-semibold">Customer</p>
                        <p class="mt-1 font-medium text-celestial">{{ $order->customer_name }}</p>
                        <p class="text-xs text-ink-muted">{{ $order->customer_email }} &bull; {{ $order->customer_phone }}</p>
                    </div>
                    <div>
                        <p class="text-xs uppercase text-ink-muted font-semibold">Shipping Address</p>
                        <p class="mt-1 text-xs text-ink leading-relaxed">
                            {{ $order->shipping_address_line_1 }}<br>
                            @if ($order->shipping_address_line_2) {{ $order->shipping_address_line_2 }}<br> @endif
                            {{ $order->shipping_city }}, {{ $order->shipping_state }} - {{ $order->shipping_postal_code }}<br>
                            {{ $order->shipping_country }}
                        </p>
                    </div>
                </div>

                <div class="pt-4 border-t border-ivory-deep">
                    <h3 class="text-xs font-semibold uppercase tracking-wider text-ink-muted mb-3">Ordered Items</h3>
                    <div class="space-y-2 text-sm">
                        @foreach ($order->items as $item)
                            <div class="flex justify-between py-2 border-b border-ivory-deep/50">
                                <div>
                                    <p class="font-medium text-celestial">{{ $item->product_name }}</p>
                                    <p class="text-xs text-ink-muted">SKU: {{ $item->sku }} @if ($item->variant_name) &bull; {{ $item->variant_name }} @endif &bull; Qty: {{ $item->quantity }}</p>
                                </div>
                                <span class="font-semibold">₹{{ number_format((float) $item->line_total, 2) }}</span>
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-4 space-y-1 text-sm max-w-xs ml-auto">
                        <div class="flex justify-between text-ink-muted"><span>Subtotal</span><span>₹{{ number_format((float) $order->subtotal, 2) }}</span></div>
                        <div class="flex justify-between text-ink-muted"><span>Discount</span><span>-₹{{ number_format((float) $order->discount_total, 2) }}</span></div>
                        <div class="flex justify-between text-ink-muted"><span>Shipping</span><span>₹{{ number_format((float) $order->shipping_total, 2) }}</span></div>
                        <div class="flex justify-between font-semibold text-base text-celestial pt-2 border-t border-ivory-deep"><span>Grand Total</span><span>₹{{ number_format((float) $order->grand_total, 2) }}</span></div>
                    </div>
                </div>
            </div>

            @if ($order->payment)
                <div class="card-luxury p-6 flex items-center justify-between gap-4">
                    <div>
                        <h3 class="font-serif text-xl font-semibold text-celestial">Payment Record</h3>
                        <p class="text-xs text-ink-muted mt-1">
                            Method: <strong class="uppercase">{{ $order->payment->payment_method }}</strong> &bull;
                            Status: <strong class="capitalize">{{ $order->payment->status }}</strong>
                            @if ($order->payment->transaction_reference) &bull; Ref: {{ $order->payment->transaction_reference }} @endif
                        </p>
                    </div>
                    <a href="{{ route('admin.payments.show', $order->payment) }}" class="btn-secondary !py-2 text-xs">Verify / Manage Payment</a>
                </div>
            @endif
        </div>

        <div class="lg:col-span-4 card-luxury p-6">
            <h2 class="font-serif text-xl font-semibold text-celestial mb-4">Update Fulfillment</h2>
            <form method="POST" action="{{ route('admin.orders.update', $order) }}" class="space-y-4">
                @csrf
                @method('PATCH')
                <div>
                    <label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Order Status</label>
                    <select name="status" class="input-luxury">
                        @foreach ($statuses as $st)
                            <option value="{{ $st }}" @selected($order->status === $st)>{{ ucfirst($st) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Courier Name</label>
                    <input type="text" name="courier_name" value="{{ old('courier_name', $order->courier_name) }}" class="input-luxury" placeholder="BlueDart / Delhivery">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Tracking Number</label>
                    <input type="text" name="tracking_number" value="{{ old('tracking_number', $order->tracking_number) }}" class="input-luxury">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-ink-muted mb-1">Admin Notes</label>
                    <textarea name="admin_notes" rows="3" class="input-luxury">{{ old('admin_notes', $order->admin_notes) }}</textarea>
                </div>
                <button type="submit" class="btn-primary w-full justify-center">Update Order</button>
            </form>
        </div>
    </div>
@endsection
