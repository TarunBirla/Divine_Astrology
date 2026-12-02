@extends('layouts.app')

@section('title', 'Checkout — Divine Astrology')

@section('content')
    @php
        $symbol = config('divine.currency_symbol', '₹');
        $defaultAddress = $addresses->first();
    @endphp

    <div class="bg-ivory-soft border-b border-ivory-deep py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-breadcrumb :items="[['label' => 'Bag', 'url' => route('cart.index')], ['label' => 'Checkout']]" />
            <div class="mt-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <h1 class="font-serif text-4xl font-semibold text-celestial">Checkout</h1>
                @guest
                    <p class="text-xs text-ink-muted">
                        Checking out as Guest &bull; <a href="{{ route('login') }}" class="font-semibold text-celestial underline">Sign in</a> for saved addresses
                    </p>
                @endguest
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12" x-data="checkoutForm({
        subtotal: {{ $summary['subtotal'] }},
        discount: {{ $summary['discount_total'] }},
        tax: {{ $summary['tax_total'] }},
        methods: @js($summary['shipping_methods']->map(fn($m) => ['id' => $m->id, 'cost' => (float) $m->cost, 'free_above' => $m->free_above_amount ? (float) $m->free_above_amount : null])->values()),
        selectedMethod: {{ $summary['selected_shipping']?->id ?? 'null' }},
        paymentMethod: '{{ old('payment_method', 'cod') }}',
        createAccount: {{ old('create_account') ? 'true' : 'false' }},
        addresses: @js($addresses),
    })">
        @if ($errors->any())
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('checkout.store') }}" class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
            @csrf

            <div class="lg:col-span-7 space-y-8">
                {{-- Saved Addresses for Registered Users --}}
                @auth
                    @if ($addresses->isNotEmpty())
                        <div class="rounded-2xl border border-ivory-deep bg-white p-6 shadow-card">
                            <h2 class="font-serif text-2xl font-semibold text-celestial mb-4">Select Saved Address</h2>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                @foreach ($addresses as $addr)
                                    <button
                                        type="button"
                                        @click="fillAddress(@js($addr))"
                                        class="text-left rounded-xl border border-ivory-deep p-4 hover:border-champagne hover:bg-ivory-soft/50 transition text-xs"
                                    >
                                        <span class="font-semibold text-celestial">{{ $addr->label ?: 'Saved Address' }}</span>
                                        <p class="mt-1 text-ink">{{ $addr->full_name }} ({{ $addr->phone }})</p>
                                        <p class="text-ink-muted">{{ $addr->address_line_1 }}, {{ $addr->city }}, {{ $addr->state }} - {{ $addr->postal_code }}</p>
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @endif
                @endauth

                {{-- Customer & Shipping Details --}}
                <div class="rounded-2xl border border-ivory-deep bg-white p-6 sm:p-8 shadow-card space-y-5">
                    <h2 class="font-serif text-2xl font-semibold text-celestial">Contact &amp; Shipping Details</h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Full Name *</label>
                            <input type="text" name="customer_name" x-model="form.customer_name" value="{{ old('customer_name', $defaultAddress?->full_name ?? $user?->name) }}" required class="input-luxury">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Email Address *</label>
                            <input type="email" name="customer_email" value="{{ old('customer_email', $user?->email) }}" required class="input-luxury">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Mobile Number *</label>
                            <input type="text" name="customer_phone" x-model="form.customer_phone" value="{{ old('customer_phone', $defaultAddress?->phone ?? $user?->phone) }}" required class="input-luxury">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Street Address *</label>
                            <input type="text" name="shipping_address_line_1" x-model="form.address_1" value="{{ old('shipping_address_line_1', $defaultAddress?->address_line_1) }}" required class="input-luxury" placeholder="House / Flat No., Building, Street">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Landmark / Apartment (Optional)</label>
                            <input type="text" name="shipping_address_line_2" x-model="form.address_2" value="{{ old('shipping_address_line_2', $defaultAddress?->address_line_2) }}" class="input-luxury">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">City *</label>
                            <input type="text" name="shipping_city" x-model="form.city" value="{{ old('shipping_city', $defaultAddress?->city) }}" required class="input-luxury">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">State *</label>
                            <input type="text" name="shipping_state" x-model="form.state" value="{{ old('shipping_state', $defaultAddress?->state) }}" required class="input-luxury">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">PIN Code *</label>
                            <input type="text" name="shipping_postal_code" x-model="form.postal_code" value="{{ old('shipping_postal_code', $defaultAddress?->postal_code) }}" required class="input-luxury">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Country *</label>
                            <input type="text" name="shipping_country" x-model="form.country" value="{{ old('shipping_country', $defaultAddress?->country ?? 'India') }}" required class="input-luxury">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Order Notes (Optional)</label>
                            <textarea name="customer_notes" rows="2" class="input-luxury" placeholder="Gift note or delivery instructions...">{{ old('customer_notes') }}</textarea>
                        </div>
                    </div>

                    @auth
                        <label class="flex items-center gap-2 text-xs text-ink-muted">
                            <input type="checkbox" name="save_address" value="1" class="rounded border-ivory-deep text-celestial focus:ring-champagne">
                            Save this shipping address to my account
                        </label>
                    @else
                        <div class="pt-3 border-t border-ivory-deep space-y-3">
                            <div class="rounded-xl bg-lavender-band/70 border border-[#E6DCEB] px-3.5 py-2.5 text-xs text-ink-muted leading-relaxed">
                                Your Divine Astrology account will be created automatically using your email so you can view &amp; track all orders in <strong class="text-celestial">My Account</strong> (Default password: <code class="font-mono font-semibold text-celestial">{{ config('divine.default_customer_password', 'Divine@123') }}</code>).
                            </div>
                            <label class="flex items-center gap-2 text-xs font-medium text-celestial">
                                <input type="checkbox" name="create_account" value="1" x-model="createAccount" class="rounded border-ivory-deep text-celestial focus:ring-champagne">
                                Or choose a custom password for your account
                            </label>
                            <div x-show="createAccount" x-cloak class="mt-2">
                                <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Choose Custom Password (min 8 characters)</label>
                                <input type="password" name="account_password" class="input-luxury">
                            </div>
                        </div>
                    @endauth
                </div>

                {{-- Shipping Method --}}
                @if ($summary['shipping_methods']->isNotEmpty())
                    <div class="rounded-2xl border border-ivory-deep bg-white p-6 sm:p-8 shadow-card space-y-4">
                        <h2 class="font-serif text-2xl font-semibold text-celestial">Delivery Method</h2>
                        <div class="space-y-3">
                            @foreach ($summary['shipping_methods'] as $method)
                                <label class="flex items-center justify-between gap-4 rounded-xl border border-ivory-deep p-4 cursor-pointer hover:border-champagne transition">
                                    <div class="flex items-start gap-3">
                                        <input type="radio" name="shipping_method_id" value="{{ $method->id }}" x-model.number="selectedMethod" class="mt-1 text-celestial focus:ring-champagne">
                                        <div>
                                            <span class="font-semibold text-sm text-celestial">{{ $method->name }}</span>
                                            <p class="text-xs text-ink-muted">{{ $method->description }}</p>
                                        </div>
                                    </div>
                                    <span class="text-sm font-semibold text-celestial">
                                        {{ $symbol }}{{ number_format((float) $method->cost, 0) }}
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Payment Method (Database-Only / No Gateway) --}}
                <div class="rounded-2xl border border-ivory-deep bg-white p-6 sm:p-8 shadow-card space-y-4">
                    <div>
                        <h2 class="font-serif text-2xl font-semibold text-celestial">Payment Method</h2>
                        <p class="text-xs text-ink-muted mt-1">All manual payments remain in <strong>Pending</strong> verification until confirmed by our team.</p>
                    </div>

                    <div class="space-y-3">
                        <label class="flex items-start gap-3 rounded-xl border border-ivory-deep p-4 cursor-pointer hover:border-champagne">
                            <input type="radio" name="payment_method" value="cod" x-model="paymentMethod" class="mt-1 text-celestial focus:ring-champagne">
                            <div>
                                <span class="font-semibold text-sm text-celestial">Cash on Delivery (COD)</span>
                                <p class="text-xs text-ink-muted">Pay in cash or UPI upon delivery.</p>
                            </div>
                        </label>

                        <label class="flex items-start gap-3 rounded-xl border border-ivory-deep p-4 cursor-pointer hover:border-champagne">
                            <input type="radio" name="payment_method" value="manual_upi" x-model="paymentMethod" class="mt-1 text-celestial focus:ring-champagne">
                            <div class="w-full">
                                <span class="font-semibold text-sm text-celestial">Manual UPI Transfer</span>
                                <p class="text-xs text-ink-muted">Transfer to UPI ID: <strong class="text-celestial">{{ $upiId }}</strong> and share your reference ID below (optional).</p>
                            </div>
                        </label>

                        <label class="flex items-start gap-3 rounded-xl border border-ivory-deep p-4 cursor-pointer hover:border-champagne">
                            <input type="radio" name="payment_method" value="bank_transfer" x-model="paymentMethod" class="mt-1 text-celestial focus:ring-champagne">
                            <div class="w-full">
                                <span class="font-semibold text-sm text-celestial">Manual Bank Transfer (NEFT / IMPS)</span>
                                <pre class="mt-1.5 text-[11px] font-sans text-ink-muted whitespace-pre-line">{{ $bankDetails }}</pre>
                            </div>
                        </label>
                    </div>

                    <div x-show="paymentMethod !== 'cod'" x-cloak class="pt-2">
                        <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">UTR / Transaction Reference (Optional)</label>
                        <input type="text" name="transaction_reference" value="{{ old('transaction_reference') }}" class="input-luxury" placeholder="Enter UPI/Bank reference if transferred">
                    </div>
                </div>
            </div>

            {{-- Order Review Sidebar --}}
            <aside class="lg:col-span-5 rounded-2xl border border-ivory-deep bg-white p-6 sm:p-8 shadow-luxury space-y-6 sticky top-28">
                <h2 class="font-serif text-2xl font-semibold text-celestial">Order Review</h2>

                <div class="space-y-3 max-h-80 overflow-y-auto pr-1">
                    @foreach ($summary['items'] as $item)
                        <div class="flex items-center justify-between gap-3 text-sm pb-3 border-b border-ivory-deep/60">
                            <div>
                                <p class="font-medium text-celestial">{{ $item->product->name }}</p>
                                <p class="text-xs text-ink-muted">
                                    Qty: {{ $item->quantity }}
                                    @if ($item->variant) &bull; {{ $item->variant->name }} @endif
                                </p>
                            </div>
                            <span class="font-semibold text-celestial">{{ $symbol }}{{ number_format($item->live_line_total, 2) }}</span>
                        </div>
                    @endforeach
                </div>

                <div class="space-y-2 text-sm">
                    <div class="flex justify-between text-ink-muted">
                        <span>Subtotal</span>
                        <span>{{ $symbol }}{{ number_format($summary['subtotal'], 2) }}</span>
                    </div>
                    @if ($summary['discount_total'] > 0)
                        <div class="flex justify-between text-celestial">
                            <span>Coupon ({{ $summary['coupon']?->code }})</span>
                            <span>-{{ $symbol }}{{ number_format($summary['discount_total'], 2) }}</span>
                        </div>
                    @endif
                    <div class="flex justify-between text-ink-muted">
                        <span>Shipping</span>
                        <span x-text="shippingCost > 0 ? '{{ $symbol }}' + shippingCost.toFixed(2) : 'Free'"></span>
                    </div>
                    @if ($summary['tax_total'] > 0)
                        <div class="flex justify-between text-ink-muted">
                            <span>Tax</span>
                            <span>{{ $symbol }}{{ number_format($summary['tax_total'], 2) }}</span>
                        </div>
                    @endif
                    <div class="flex justify-between text-lg font-semibold text-celestial pt-3 border-t border-ivory-deep">
                        <span>Grand Total</span>
                        <span x-text="'{{ $symbol }}' + grandTotal.toFixed(2)"></span>
                    </div>
                </div>

                <button type="submit" class="btn-primary w-full justify-center py-3.5 text-base">
                    Place Order
                </button>
            </aside>
        </form>
    </div>

    <script>
        function checkoutForm(cfg) {
            const firstAddr = cfg.addresses.length > 0 ? cfg.addresses[0] : null;
            return {
                subtotal: cfg.subtotal,
                discount: cfg.discount,
                tax: cfg.tax,
                methods: cfg.methods,
                selectedMethod: cfg.selectedMethod,
                paymentMethod: cfg.paymentMethod,
                createAccount: cfg.createAccount,
                form: {
                    customer_name: @json(old('customer_name')) || (firstAddr ? firstAddr.full_name : @json(auth()->user()?->name ?? '')),
                    customer_phone: @json(old('customer_phone')) || (firstAddr ? firstAddr.phone : @json(auth()->user()?->phone ?? '')),
                    address_1: @json(old('shipping_address_line_1')) || (firstAddr ? firstAddr.address_line_1 : ''),
                    address_2: @json(old('shipping_address_line_2')) || (firstAddr ? (firstAddr.address_line_2 || '') : ''),
                    city: @json(old('shipping_city')) || (firstAddr ? firstAddr.city : ''),
                    state: @json(old('shipping_state')) || (firstAddr ? firstAddr.state : ''),
                    postal_code: @json(old('shipping_postal_code')) || (firstAddr ? firstAddr.postal_code : ''),
                    country: @json(old('shipping_country')) || (firstAddr ? firstAddr.country : 'India'),
                },
                fillAddress(addr) {
                    this.form.customer_name = addr.full_name;
                    this.form.customer_phone = addr.phone;
                    this.form.address_1 = addr.address_line_1;
                    this.form.address_2 = addr.address_line_2 || '';
                    this.form.city = addr.city;
                    this.form.state = addr.state;
                    this.form.postal_code = addr.postal_code;
                    this.form.country = addr.country || 'India';
                },
                get netSubtotal() {
                    return Math.max(0, this.subtotal - this.discount);
                },
                get shippingCost() {
                    const m = this.methods.find(x => x.id === this.selectedMethod) || this.methods[0];
                    if (!m || this.netSubtotal <= 0) return 0;
                    if (m.free_above !== null && this.netSubtotal >= m.free_above) return 0;
                    return m.cost;
                },
                get grandTotal() {
                    return this.netSubtotal + this.shippingCost + this.tax;
                },
            };
        }
    </script>
@endsection
