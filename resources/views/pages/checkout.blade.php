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
        grandTotal: {{ $summary['grand_total'] }},
        stockCheckUrl: @js(route('checkout.stock-check')),
        razorpayEnabled: {{ !empty($razorpay['enabled']) ? 'true' : 'false' }},
        razorpayIsDemo: {{ !empty($razorpay['is_demo']) ? 'true' : 'false' }},
        razorpayOrderUrl: @js(route('checkout.razorpay.order')),
        razorpayVerifyUrl: @js(route('checkout.razorpay.verify')),
        pincodeCheckUrl: @js(route('shipping.check-pincode')),
        delhiveryEnabled: {{ !empty($delhivery['enabled']) ? 'true' : 'false' }},
        paymentMethod: 'razorpay',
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
                            <div class="flex gap-1.5">
                                <input type="text" name="shipping_postal_code" x-model="form.postal_code" @input="if (String(form.postal_code || '').replace(/\D/g, '').length === 6) checkPincode()" value="{{ old('shipping_postal_code', $defaultAddress?->postal_code) }}" required class="input-luxury !py-2 text-xs flex-1">
                                <button type="button" x-show="delhiveryEnabled" @click="checkPincode()" :disabled="checkingPin" class="btn-secondary !py-2 !px-3 text-[11px] shrink-0">
                                    <span x-text="checkingPin ? '...' : 'Verify PIN'"></span>
                                </button>
                            </div>
                            <p x-show="pincodeMsg" x-cloak class="mt-1 text-[11px]" :class="pincodeOk ? 'text-emerald-700' : 'text-amber-700'" x-text="pincodeMsg"></p>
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

                {{-- Payment Method (Razorpay Only) --}}
                <div class="rounded-2xl border border-ivory-deep bg-white p-5 sm:p-6 shadow-card space-y-3">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h2 class="font-serif text-xl font-semibold text-celestial">Payment Method</h2>
                        <span class="text-[11px] text-ink-muted">
                            @if (! empty($razorpay['is_demo']))
                                Razorpay Demo Simulator Ready
                            @elseif (! empty($razorpay['is_test_key']))
                                Razorpay Test Gateway Active
                            @else
                                Secured by Razorpay
                            @endif
                        </span>
                    </div>

                    <label class="flex items-start justify-between gap-3 rounded-xl border-2 border-celestial bg-lavender-band/60 p-3.5 cursor-pointer transition">
                        <div class="flex items-start gap-2.5">
                            <input type="radio" name="payment_method" value="razorpay" x-model="paymentMethod" checked class="mt-0.5 text-celestial focus:ring-champagne">
                            <div class="text-xs">
                                <span class="font-semibold text-celestial block">Instant Online Payment (UPI / Cards / NetBanking)</span>
                                <span class="text-ink-muted">Pay instantly with GPay, PhonePe, Paytm, Visa/Mastercard, or NetBanking.</span>
                            </div>
                        </div>
                        <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider {{ !empty($razorpay['is_demo']) ? 'bg-amber-100 text-amber-800 border border-amber-200' : (!empty($razorpay['is_test_key']) ? 'bg-[#F3EBF7] text-[#4A2852] border border-[#C8A46B]/60' : 'bg-emerald-100 text-emerald-800 border border-emerald-200') }}">
                            {{ !empty($razorpay['is_demo']) ? 'Demo Mode' : (!empty($razorpay['is_test_key']) ? 'Test Mode' : 'Verified') }}
                        </span>
                    </label>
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
                        <div class="flex items-center justify-between gap-3 text-xs pb-2.5 border-b border-ivory-deep/60" x-show="getItemQty({{ $item->id }}, {{ (int) $item->quantity }}) > 0">
                            <div class="min-w-0 flex-1">
                                <p class="font-semibold text-celestial truncate">{{ $item->product->name }}</p>
                                <p class="text-[11px] text-ink-muted">
                                    @if ($item->variant) {{ $item->variant->name }} &bull; @endif
                                    <span class="{{ $itemStock <= 3 ? 'text-amber-700 font-semibold' : 'text-emerald-700' }}">{{ $itemStock }} in stock</span>
                                </p>
                                <div class="mt-1.5 flex items-center gap-2">
                                    <div class="inline-flex items-center rounded-full border border-ivory-deep bg-ivory-soft/70 px-1 py-0.5 text-[11px]">
                                        <button
                                            type="button"
                                            :disabled="updatingQty"
                                            @click="updateCheckoutQty({{ $item->id }}, getItemQty({{ $item->id }}, {{ (int) $item->quantity }}) - 1, {{ $itemStock }})"
                                            class="px-2 py-0.5 font-semibold text-celestial hover:bg-white rounded-full transition disabled:opacity-40"
                                            aria-label="Decrease quantity"
                                        >&minus;</button>
                                        <span class="px-2 font-semibold text-celestial" x-text="getItemQty({{ $item->id }}, {{ (int) $item->quantity }})"></span>
                                        <button
                                            type="button"
                                            :disabled="updatingQty || getItemQty({{ $item->id }}, {{ (int) $item->quantity }}) >= {{ $itemStock }}"
                                            @click="updateCheckoutQty({{ $item->id }}, getItemQty({{ $item->id }}, {{ (int) $item->quantity }}) + 1, {{ $itemStock }})"
                                            class="px-2 py-0.5 font-semibold text-celestial hover:bg-white rounded-full transition disabled:opacity-40"
                                            aria-label="Increase quantity"
                                        >+</button>
                                    </div>
                                    <button
                                        type="button"
                                        :disabled="updatingQty"
                                        @click="updateCheckoutQty({{ $item->id }}, 0, {{ $itemStock }})"
                                        class="p-1 text-ink-subtle hover:text-red-600 rounded-full transition disabled:opacity-40"
                                        title="Remove item"
                                        aria-label="Remove item"
                                    >
                                        <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                    </button>
                                </div>
                            </div>
                            <span class="font-semibold text-celestial shrink-0" x-text="formatMoney(getItemLineTotal({{ $item->id }}, {{ (float) $item->live_line_total }}))">{{ $symbol }}{{ number_format($item->live_line_total, 2) }}</span>
                        </div>
                    @endforeach
                </div>

                <div class="space-y-1.5 text-xs">
                    <div class="flex justify-between text-ink-muted">
                        <span>Subtotal</span>
                        <span x-text="formatMoney(totals.subtotal)">{{ $symbol }}{{ number_format($summary['subtotal'], 2) }}</span>
                    </div>
                    <div class="flex justify-between text-celestial" x-show="totals.discount_total > 0" @if ($summary['discount_total'] <= 0) x-cloak @endif>
                        <span>Coupon ({{ $summary['coupon']?->code }})</span>
                        <span x-text="'-' + formatMoney(totals.discount_total)">-{{ $symbol }}{{ number_format($summary['discount_total'], 2) }}</span>
                    </div>
                    <div class="flex justify-between text-ink-muted">
                        <span>Delivery</span>
                        <span x-text="totals.shipping_total > 0 ? formatMoney(totals.shipping_total) : 'Free'">{{ $summary['shipping_total'] > 0 ? ($symbol . number_format($summary['shipping_total'], 2)) : 'Free' }}</span>
                    </div>
                    <div class="flex justify-between text-ink-muted" x-show="totals.tax_total > 0" @if ($summary['tax_total'] <= 0) x-cloak @endif>
                        <span>Tax</span>
                        <span x-text="formatMoney(totals.tax_total)">{{ $symbol }}{{ number_format($summary['tax_total'], 2) }}</span>
                    </div>
                    <div class="flex justify-between text-base font-semibold text-celestial pt-2.5 border-t border-ivory-deep">
                        <span>Grand Total</span>
                        <span x-text="formatMoney(totals.grand_total)">{{ $symbol }}{{ number_format($summary['grand_total'], 2) }}</span>
                    </div>
                </div>

                <button type="submit" :disabled="submitting || updatingQty" class="btn-primary w-full justify-center py-3 text-sm">
                    <span x-text="submitting ? 'Processing Checkout...' : ('Pay Now (' + formatMoney(totals.grand_total) + ')')">Pay Now ({{ $symbol }}{{ number_format($summary['grand_total'], 2) }})</span>
                </button>
            </aside>
        </form>

        {{-- Interactive Razorpay Demo Checkout Simulator Modal (Used only in Demo Mode; Live Mode opens checkout.razorpay.com) --}}
        <div x-show="demoModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-ink/60 backdrop-blur-sm">
            <div class="w-full max-w-md rounded-2xl bg-white border border-[#E6DCEB] shadow-2xl overflow-hidden">
                <div class="bg-[#2B1734] text-white px-5 py-4 flex items-center justify-between">
                    <div>
                        <span class="text-[10px] uppercase tracking-widest text-[#E6C792] font-semibold">Demo Checkout</span>
                        <h3 class="font-serif text-xl font-semibold text-white">Crystal ऊर्जा Store</h3>
                    </div>
                    <div class="text-right">
                        <span class="text-[11px] text-white/75 block">Payable</span>
                        <strong class="text-base text-[#E6C792]">{{ $symbol }}{{ number_format($summary['grand_total'], 2) }}</strong>
                    </div>
                </div>
                <div class="p-5 space-y-4 text-xs">
                    <div class="rounded-xl bg-ivory-soft border border-ivory-deep p-3 space-y-1 text-ink-muted">
                        <div><strong>Order Ref:</strong> <span class="font-mono text-celestial" x-text="demoPayload?.order_id"></span></div>
                        <div><strong>Payment Ref:</strong> <span class="font-mono text-celestial" x-text="demoPayload?.demo_payment_id"></span></div>
                    </div>
                    <div class="grid grid-cols-2 gap-2.5">
                        <button type="button" @click="cancelDemoPayment()" class="btn-secondary justify-center !py-2.5 text-xs">Cancel</button>
                        <button type="button" @click="confirmDemoPayment()" :disabled="submitting" class="btn-primary justify-center !py-2.5 text-xs">
                            <span x-text="submitting ? 'Verifying...' : 'Complete Demo Pay'"></span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function checkoutForm(cfg) {
            const firstAddr = cfg.addresses.length > 0 ? cfg.addresses[0] : null;
            return {
                paymentMethod: cfg.paymentMethod,
                razorpayEnabled: cfg.razorpayEnabled,
                razorpayIsDemo: cfg.razorpayIsDemo,
                createAccount: cfg.createAccount,
                submitting: false,
                updatingQty: false,
                checkingPin: false,
                pincodeOk: false,
                pincodeMsg: '',
                delhiveryEnabled: cfg.delhiveryEnabled,
                demoModalOpen: false,
                demoPayload: null,
                pendingFormEl: null,
                stockAlert: '',
                currencySymbol: @json($symbol),
                totals: {
                    subtotal: {{ (float) $summary['subtotal'] }},
                    discount_total: {{ (float) $summary['discount_total'] }},
                    shipping_total: {{ (float) $summary['shipping_total'] }},
                    tax_total: {{ (float) $summary['tax_total'] }},
                    grand_total: {{ (float) $summary['grand_total'] }},
                },
                itemMap: @json($summary['items']->mapWithKeys(fn ($i) => [$i->id => ['quantity' => (int) $i->quantity, 'line_total' => (float) $i->live_line_total]])->all()),
                formatMoney(val) {
                    const num = Number(val || 0);
                    return this.currencySymbol + num.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                },
                getItemQty(id, fallback) {
                    return Object.prototype.hasOwnProperty.call(this.itemMap, id) ? this.itemMap[id].quantity : 0;
                },
                getItemLineTotal(id, fallback) {
                    return Object.prototype.hasOwnProperty.call(this.itemMap, id) ? this.itemMap[id].line_total : 0;
                },
                async updateCheckoutQty(itemId, newQty, maxStock) {
                    if (this.updatingQty) return;
                    if (newQty > maxStock) {
                        this.stockAlert = `Only ${maxStock} unit(s) available in stock.`;
                        return;
                    }
                    this.updatingQty = true;
                    this.stockAlert = '';
                    try {
                        const res = await fetch(`/cart/items/${itemId}`, {
                            method: 'PATCH',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': this.csrfToken(),
                            },
                            body: JSON.stringify({ quantity: Math.max(0, newQty) }),
                        });
                        const data = await res.json();
                        if (!res.ok || !data.drawer) {
                            this.stockAlert = data.message || 'Unable to update quantity.';
                            return;
                        }
                        const d = data.drawer;
                        if (Number(d.item_count || 0) === 0) {
                            window.location.href = @json(route('cart.index'));
                            return;
                        }
                        this.totals = {
                            subtotal: Number(d.subtotal || 0),
                            discount_total: Number(d.discount_total || 0),
                            shipping_total: Number(d.shipping_total || 0),
                            tax_total: Number(d.tax_total || 0),
                            grand_total: Number(d.grand_total || 0),
                        };
                        const nextMap = {};
                        (d.items || []).forEach((it) => {
                            nextMap[it.id] = { quantity: Number(it.quantity), line_total: Number(it.line_total) };
                        });
                        this.itemMap = nextMap;
                        if (window.Alpine && Alpine.store('cartDrawer')) {
                            const drawerStore = Alpine.store('cartDrawer');
                            if (typeof drawerStore.applyDrawer === 'function') {
                                drawerStore.applyDrawer(d);
                            }
                        }
                    } catch (err) {
                        this.stockAlert = 'Network error while updating quantity. Please try again.';
                    } finally {
                        this.updatingQty = false;
                    }
                },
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
                async checkPincode() {
                    const pin = String(this.form.postal_code || '').trim();
                    if (!pin) {
                        this.pincodeOk = false;
                        this.pincodeMsg = 'Enter a 6-digit PIN code first.';
                        return;
                    }
                    this.checkingPin = true;
                    this.pincodeMsg = '';
                    try {
                        const res = await fetch(cfg.pincodeCheckUrl + '?pincode=' + encodeURIComponent(pin), {
                            headers: { 'Accept': 'application/json' },
                        });
                        const data = await res.json();
                        this.pincodeOk = Boolean(data.serviceable);
                        this.pincodeMsg = data.message || 'Checked delivery availability.';
                        if (data.city && !this.form.city) this.form.city = data.city;
                        if (data.totals) {
                            this.totals = {
                                subtotal: Number(data.totals.subtotal || 0),
                                discount_total: Number(data.totals.discount_total || 0),
                                shipping_total: Number(data.totals.shipping_total || 0),
                                tax_total: Number(data.totals.tax_total || 0),
                                grand_total: Number(data.totals.grand_total || 0),
                            };
                            if (this.pincodeOk && data.delhivery_rate && Number(data.totals.shipping_total || 0) > 0) {
                                this.pincodeMsg += ` Delivery charge: ₹${Number(data.totals.shipping_total).toFixed(0)}.`;
                            } else if (this.pincodeOk && Number(data.totals.shipping_total || 0) === 0) {
                                this.pincodeMsg += ' Free delivery applied!';
                            }
                        }
                    } catch (e) {
                        this.pincodeOk = false;
                        this.pincodeMsg = 'Could not verify PIN right now.';
                    } finally {
                        this.checkingPin = false;
                    }
                },
                csrfToken() {
                    return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                },
                collectFormObject(formEl) {
                    const fd = new FormData(formEl);
                    const obj = {};
                    fd.forEach((v, k) => { obj[k] = v; });
                    return obj;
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
                    } catch (err) {}

                    if (this.paymentMethod === 'razorpay' && this.razorpayEnabled) {
                        await this.startRazorpayCheckout(e.target);
                        return;
                    }

                    e.target.submit();
                },
                async startRazorpayCheckout(formEl) {
                    this.pendingFormEl = formEl;
                    try {
                        const shippingMethodId = formEl.querySelector('input[name="shipping_method_id"]')?.value || '';
                        const res = await fetch(cfg.razorpayOrderUrl, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': this.csrfToken(),
                            },
                            body: JSON.stringify({ shipping_method_id: shippingMethodId || null }),
                        });
                        const data = await res.json();
                        if (!res.ok || !data.ok) {
                            this.stockAlert = data.message || 'Could not initiate online payment.';
                            this.submitting = false;
                            return;
                        }

                        if (data.is_demo) {
                            this.demoPayload = data;
                            this.demoModalOpen = true;
                            this.submitting = false;
                            return;
                        }

                        await this.openLiveRazorpaySdk(data, formEl);
                    } catch (err) {
                        this.stockAlert = 'Unable to connect to payment gateway. Please try again.';
                        this.submitting = false;
                    }
                },
                async confirmDemoPayment() {
                    if (!this.demoPayload || !this.pendingFormEl) return;
                    this.submitting = true;
                    await this.verifyRazorpaySignature({
                        razorpay_order_id: this.demoPayload.order_id,
                        razorpay_payment_id: this.demoPayload.demo_payment_id,
                        razorpay_signature: this.demoPayload.demo_signature,
                    });
                },
                cancelDemoPayment() {
                    this.demoModalOpen = false;
                    this.submitting = false;
                },
                loadRazorpayScript() {
                    return new Promise((resolve, reject) => {
                        if (window.Razorpay) return resolve();
                        const script = document.createElement('script');
                        script.src = 'https://checkout.razorpay.com/v1/checkout.js';
                        script.onload = resolve;
                        script.onerror = reject;
                        document.head.appendChild(script);
                    });
                },
                async openLiveRazorpaySdk(orderData, formEl) {
                    try {
                        await this.loadRazorpayScript();
                    } catch (e) {
                        this.stockAlert = 'Failed to load payment gateway.';
                        this.submitting = false;
                        return;
                    }

                    const payload = this.collectFormObject(formEl);
                    const self = this;
                    try {
                        const rzp = new window.Razorpay({
                            key: orderData.key_id,
                            amount: orderData.amount,
                            currency: orderData.currency || 'INR',
                            name: 'Crystal ऊर्जा',
                            description: 'Crystal & Sacred Wellness Order',
                            order_id: orderData.order_id,
                            remember_customer: false,
                            prefill: {
                                name: payload.customer_name || '',
                                email: payload.customer_email || '',
                                contact: payload.customer_phone || '',
                            },
                            theme: { color: '#5B3A62' },
                            modal: {
                                ondismiss: () => {
                                    self.submitting = false;
                                },
                            },
                            handler: async (response) => {
                                await self.verifyRazorpaySignature(response);
                            },
                        });
                        rzp.on('payment.failed', (resp) => {
                            self.stockAlert = resp?.error?.description || 'Payment failed or was cancelled.';
                            self.submitting = false;
                        });
                        rzp.open();
                    } catch (sdkErr) {
                        this.stockAlert = sdkErr?.message || 'Unable to launch payment popup.';
                        this.submitting = false;
                    }
                },
                async verifyRazorpaySignature(rzpResponse) {
                    const formObj = this.collectFormObject(this.pendingFormEl);
                    formObj.payment_method = 'razorpay';
                    formObj.razorpay_order_id = rzpResponse.razorpay_order_id;
                    formObj.razorpay_payment_id = rzpResponse.razorpay_payment_id;
                    formObj.razorpay_signature = rzpResponse.razorpay_signature;

                    try {
                        const res = await fetch(cfg.razorpayVerifyUrl, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': this.csrfToken(),
                            },
                            body: JSON.stringify(formObj),
                        });
                        const data = await res.json();
                        if (!res.ok || !data.ok) {
                            const firstErr = data?.errors
                                ? Object.values(data.errors)[0]?.[0]
                                : (data.message || 'Payment verification failed.');
                            this.stockAlert = firstErr;
                            this.demoModalOpen = false;
                            this.submitting = false;
                            return;
                        }
                        window.location.href = data.redirect_url;
                    } catch (e) {
                        this.stockAlert = 'Payment verification request failed.';
                        this.demoModalOpen = false;
                        this.submitting = false;
                    }
                },
            };
        }
    </script>
@endsection
