@extends('layouts.app')

@section('title', 'Checkout — Crystal ऊर्जा')
@section('robots', 'noindex, nofollow')

@section('content')
    @php
        $symbol = config('divine.currency_symbol', '₹');
        $defaultAddress = $addresses->first();
    @endphp

    <div class="bg-ivory-soft border-b border-ivory-deep py-4 sm:py-5">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <x-breadcrumb :items="[['label' => 'Bag', 'url' => route('cart.index')], ['label' => 'Checkout']]" />
                    <h1 class="mt-1 font-serif text-3xl sm:text-4xl font-semibold text-celestial leading-none">Checkout</h1>
                </div>
                @guest
                    <p class="text-xs text-ink-muted">
                        Checking out as Guest &bull; <a href="{{ route('login') }}" class="font-semibold text-celestial underline">Sign in</a> for saved addresses
                    </p>
                @endguest
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8" x-data="checkoutForm({
        subtotal: {{ $summary['subtotal'] }},
        discount: {{ $summary['discount_total'] }},
        tax: {{ $summary['tax_total'] }},
        shippingCost: {{ $summary['shipping_total'] }},
        stockCheckUrl: @js(route('checkout.stock-check')),
        paymentMethod: '{{ old('payment_method', 'manual_upi') }}',
        createAccount: {{ old('create_account') ? 'true' : 'false' }},
        addresses: @js($addresses),
    })">
        @if ($errors->any())
            <div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-700">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div x-show="stockAlert" x-cloak class="mb-4 rounded-xl border border-red-300 bg-red-50 px-4 py-3 text-xs font-medium text-red-700" x-text="stockAlert"></div>

        <form method="POST" action="{{ route('checkout.store') }}" @submit.prevent="submitWithStockCheck($event)" class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            @csrf
            <input type="hidden" name="shipping_method_id" value="{{ $summary['selected_shipping']?->id }}">

            <div class="lg:col-span-7 space-y-5">
                {{-- Saved Addresses for Registered Users --}}
                @auth
                    @if ($addresses->isNotEmpty())
                        <div class="rounded-2xl border border-ivory-deep bg-white p-4 shadow-card">
                            <h2 class="font-serif text-lg font-semibold text-celestial mb-2.5">Saved Address</h2>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                                @foreach ($addresses as $addr)
                                    <button
                                        type="button"
                                        @click="fillAddress(@js($addr))"
                                        class="text-left rounded-xl border border-ivory-deep p-3 hover:border-champagne hover:bg-ivory-soft/50 transition text-xs"
                                    >
                                        <span class="font-semibold text-celestial">{{ $addr->label ?: 'Saved Address' }}</span>
                                        <p class="mt-0.5 text-ink truncate">{{ $addr->full_name }} ({{ $addr->phone }})</p>
                                        <p class="text-ink-muted truncate">{{ $addr->address_line_1 }}, {{ $addr->city }} - {{ $addr->postal_code }}</p>
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @endif
                @endauth

                {{-- Compact Customer & Shipping Details --}}
                <div class="rounded-2xl border border-ivory-deep bg-white p-5 sm:p-6 shadow-card space-y-4">
                    <h2 class="font-serif text-xl font-semibold text-celestial pb-2 border-b border-ivory-deep/70">Contact &amp; Shipping Details</h2>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label class="block text-[11px] font-semibold uppercase tracking-wider text-ink-muted mb-1">Full Name *</label>
                            <input type="text" name="customer_name" x-model="form.customer_name" value="{{ old('customer_name', $defaultAddress?->full_name ?? $user?->name) }}" required class="input-luxury !py-2 text-xs">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold uppercase tracking-wider text-ink-muted mb-1">Email Address *</label>
                            <input type="email" name="customer_email" value="{{ old('customer_email', $user?->email) }}" required class="input-luxury !py-2 text-xs">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold uppercase tracking-wider text-ink-muted mb-1">Mobile Number *</label>
                            <input type="text" name="customer_phone" x-model="form.customer_phone" value="{{ old('customer_phone', $defaultAddress?->phone ?? $user?->phone) }}" required class="input-luxury !py-2 text-xs">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[11px] font-semibold uppercase tracking-wider text-ink-muted mb-1">Street Address *</label>
                            <input type="text" name="shipping_address_line_1" x-model="form.address_1" value="{{ old('shipping_address_line_1', $defaultAddress?->address_line_1) }}" required class="input-luxury !py-2 text-xs" placeholder="House / Flat No., Building, Street">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold uppercase tracking-wider text-ink-muted mb-1">Landmark / Apartment</label>
                            <input type="text" name="shipping_address_line_2" x-model="form.address_2" value="{{ old('shipping_address_line_2', $defaultAddress?->address_line_2) }}" class="input-luxury !py-2 text-xs">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                        <div>
                            <label class="block text-[11px] font-semibold uppercase tracking-wider text-ink-muted mb-1">City *</label>
                            <input type="text" name="shipping_city" x-model="form.city" value="{{ old('shipping_city', $defaultAddress?->city) }}" required class="input-luxury !py-2 text-xs">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold uppercase tracking-wider text-ink-muted mb-1">State *</label>
                            <input type="text" name="shipping_state" x-model="form.state" value="{{ old('shipping_state', $defaultAddress?->state) }}" required class="input-luxury !py-2 text-xs">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold uppercase tracking-wider text-ink-muted mb-1">PIN Code *</label>
                            <input type="text" name="shipping_postal_code" x-model="form.postal_code" value="{{ old('shipping_postal_code', $defaultAddress?->postal_code) }}" required class="input-luxury !py-2 text-xs">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold uppercase tracking-wider text-ink-muted mb-1">Country *</label>
                            <input type="text" name="shipping_country" x-model="form.country" value="{{ old('shipping_country', $defaultAddress?->country ?? 'India') }}" required class="input-luxury !py-2 text-xs">
                        </div>
                    </div>

                    <div>
                        <label class="block text-[11px] font-semibold uppercase tracking-wider text-ink-muted mb-1">Order Notes (Optional)</label>
                        <input type="text" name="customer_notes" value="{{ old('customer_notes') }}" class="input-luxury !py-2 text-xs" placeholder="Gift note or delivery instructions...">
                    </div>

                    @auth
                        <label class="flex items-center gap-2 text-xs text-ink-muted">
                            <input type="checkbox" name="save_address" value="1" class="rounded border-ivory-deep text-celestial focus:ring-champagne">
                            Save this shipping address to my account
                        </label>
                    @else
                        <div class="pt-2 border-t border-ivory-deep space-y-2">
                            <div class="rounded-xl bg-lavender-band/70 border border-[#E6DCEB] px-3 py-2 text-[11px] text-ink-muted leading-relaxed">
                                Your Crystal ऊर्जा account is created automatically using your email so you can view orders in <strong class="text-celestial">My Account</strong> (Default password: <code class="font-mono font-semibold text-celestial">{{ config('divine.default_customer_password', 'Divine@123') }}</code>).
                            </div>
                            <label class="flex items-center gap-2 text-xs font-medium text-celestial">
                                <input type="checkbox" name="create_account" value="1" x-model="createAccount" class="rounded border-ivory-deep text-celestial focus:ring-champagne">
                                Choose a custom password
                            </label>
                            <div x-show="createAccount" x-cloak>
                                <input type="password" name="account_password" placeholder="Custom password (min 8 characters)" class="input-luxury !py-2 text-xs">
                            </div>
                        </div>
                    @endauth
                </div>

                {{-- Compact Payment Method (UPI / Bank Transfer) --}}
                <div class="rounded-2xl border border-ivory-deep bg-white p-5 sm:p-6 shadow-card space-y-3">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h2 class="font-serif text-xl font-semibold text-celestial">Payment Method</h2>
                        <span class="text-[11px] text-ink-muted">Verified manually by our team</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <label class="flex items-start gap-2.5 rounded-xl border border-ivory-deep p-3.5 cursor-pointer hover:border-champagne">
                            <input type="radio" name="payment_method" value="manual_upi" x-model="paymentMethod" class="mt-0.5 text-celestial focus:ring-champagne">
                            <div class="text-xs">
                                <span class="font-semibold text-celestial block">Manual UPI Transfer</span>
                                <span class="text-ink-muted">UPI ID: <strong class="text-celestial">{{ $upiId }}</strong></span>
                            </div>
                        </label>

                        <label class="flex items-start gap-2.5 rounded-xl border border-ivory-deep p-3.5 cursor-pointer hover:border-champagne">
                            <input type="radio" name="payment_method" value="bank_transfer" x-model="paymentMethod" class="mt-0.5 text-celestial focus:ring-champagne">
                            <div class="text-xs">
                                <span class="font-semibold text-celestial block">Manual Bank Transfer</span>
                                <span class="text-[11px] text-ink-muted whitespace-pre-line">{{ $bankDetails }}</span>
                            </div>
                        </label>
                    </div>

                    <div>
                        <label class="block text-[11px] font-semibold uppercase tracking-wider text-ink-muted mb-1">UTR / Transaction Reference (Optional)</label>
                        <input type="text" name="transaction_reference" value="{{ old('transaction_reference') }}" class="input-luxury !py-2 text-xs" placeholder="Enter UPI/Bank reference if transferred">
                    </div>
                </div>
            </div>

            {{-- Compact Order Review Sidebar + Immediate Place Order Button --}}
            <aside class="lg:col-span-5 rounded-2xl border border-ivory-deep bg-white p-5 sm:p-6 shadow-luxury space-y-4 lg:sticky lg:top-24">
                <div class="flex items-center justify-between border-b border-ivory-deep pb-2.5">
                    <h2 class="font-serif text-2xl font-semibold text-celestial">Order Review</h2>
                    <span class="text-[11px] font-semibold text-emerald-700 bg-emerald-50 border border-emerald-200 rounded-full px-2.5 py-0.5">Live Stock Verified</span>
                </div>

                <div class="space-y-2.5 max-h-56 overflow-y-auto pr-1">
                    @foreach ($summary['items'] as $item)
                        @php
                            $itemStock = $item->variant ? (int) $item->variant->stock_quantity : (int) $item->product->stock_quantity;
                        @endphp
                        <div class="flex items-center justify-between gap-3 text-xs pb-2.5 border-b border-ivory-deep/60">
                            <div class="min-w-0">
                                <p class="font-semibold text-celestial truncate">{{ $item->product->name }}</p>
                                <p class="text-[11px] text-ink-muted">
                                    Qty: {{ $item->quantity }}
                                    @if ($item->variant) &bull; {{ $item->variant->name }} @endif
                                    &bull; <span class="{{ $itemStock <= 3 ? 'text-amber-700 font-semibold' : 'text-emerald-700' }}">{{ $itemStock }} in stock</span>
                                </p>
                            </div>
                            <span class="font-semibold text-celestial shrink-0">{{ $symbol }}{{ number_format($item->live_line_total, 2) }}</span>
                        </div>
                    @endforeach
                </div>

                <div class="space-y-1.5 text-xs">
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
                        <span>Delivery</span>
                        <span>{{ $summary['shipping_total'] > 0 ? ($symbol . number_format($summary['shipping_total'], 2)) : 'Free' }}</span>
                    </div>
                    @if ($summary['tax_total'] > 0)
                        <div class="flex justify-between text-ink-muted">
                            <span>Tax</span>
                            <span>{{ $symbol }}{{ number_format($summary['tax_total'], 2) }}</span>
                        </div>
                    @endif
                    <div class="flex justify-between text-base font-semibold text-celestial pt-2.5 border-t border-ivory-deep">
                        <span>Grand Total</span>
                        <span>{{ $symbol }}{{ number_format($summary['grand_total'], 2) }}</span>
                    </div>
                </div>

                <button type="submit" :disabled="submitting" class="btn-primary w-full justify-center py-3 text-sm">
                    <span x-text="submitting ? 'Verifying Stock & Placing Order...' : 'Place Order'"></span>
                </button>
            </aside>
        </form>
    </div>

    <script>
        function checkoutForm(cfg) {
            const firstAddr = cfg.addresses.length > 0 ? cfg.addresses[0] : null;
            return {
                paymentMethod: cfg.paymentMethod,
                createAccount: cfg.createAccount,
                submitting: false,
                stockAlert: '',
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
                    this.form.address_2 = addr.address_2 || '';
                    this.form.city = addr.city;
                    this.form.state = addr.state;
                    this.form.postal_code = addr.postal_code;
                    this.form.country = addr.country || 'India';
                },
                async submitWithStockCheck(e) {
                    this.stockAlert = '';
                    this.submitting = true;
                    try {
                        const res = await fetch(cfg.stockCheckUrl, { headers: { 'Accept': 'application/json' } });
                        const data = await res.json();
                        if (!data.ok && Array.isArray(data.issues) && data.issues.length > 0) {
                            this.stockAlert = data.issues.join(' ');
                            this.submitting = false;
                            return;
                        }
                    } catch (err) {
                        // Backend transaction lockForUpdate still enforces stock strictly
                    }
                    e.target.submit();
                },
            };
        }
    </script>
@endsection
