@extends('layouts.app')

@section('title', 'Book Astrology & Crystal Session — Crystal ऊर्जा')
@section('meta_description', 'Schedule a 40-min astrology consultation (₹1,100) or 10-min crystal consultation (₹250) online with Crystal ऊर्जा.')
@section('meta_keywords', 'book astrology consultation India, crystal consultation 250, 40 min astrology session, numerology reading, Crystal ऊर्जा booking')

@push('meta')
    @php
        $serviceLd = [
            '@context' => 'https://schema.org',
            '@type' => 'Service',
            'name' => 'Astrology (40 Min) & Crystal (10 Min) Consultation',
            'provider' => ['@type' => 'Organization', 'name' => 'Crystal ऊर्जा'],
            'areaServed' => 'IN',
            'offers' => [
                [
                    '@type' => 'Offer',
                    'name' => 'Astrology & Personal Consultation (40 Min)',
                    'priceCurrency' => 'INR',
                    'price' => (string) ($defaultFee ?? 1100),
                ],
                [
                    '@type' => 'Offer',
                    'name' => 'Crystal Consultation (10 Min)',
                    'priceCurrency' => 'INR',
                    'price' => (string) ($crystalFee ?? 250),
                ],
            ],
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($serviceLd, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
    <section
        class="bg-cream-band py-8 sm:py-10 px-4"
        x-data="consultationSlotBooking({
            minDate: @js($minDate),
            initialDate: @js(old('preferred_date', $defaultDate)),
            initialPlan: @js(old('consultation_plan', $defaultPlan ?? 'personal_40')),
            initialSlotId: @js(old('slot_id') ? (int) old('slot_id') : null),
            initialSlots: @js($initialSlots),
            slotsEndpoint: @js(route('booking.slots')),
            defaultFee: {{ (float) $defaultFee }},
            defaultDuration: {{ (int) $defaultDuration }},
            crystalFee: {{ (float) ($crystalFee ?? 250) }},
            crystalDuration: {{ (int) ($crystalDuration ?? 10) }},
            razorpayEnabled: @js((bool) ($razorpay['enabled'] ?? true)),
            razorpayIsDemo: @js((bool) ($razorpay['is_demo'] ?? true)),
            razorpayOrderUrl: @js(route('booking.razorpay.order')),
            razorpayVerifyUrl: @js(route('booking.razorpay.verify')),
        })"
    >
        <div class="max-w-7xl mx-auto">
            @if ($errors->any())
                <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-700">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div x-show="paymentError" x-cloak class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-700" x-text="paymentError"></div>

            <form method="POST" action="{{ route('booking.store') }}" @submit.prevent="submitWithRazorpay($event)" class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                @csrf
                <input type="hidden" name="consultation_plan" :value="selectedPlan">
                <input type="hidden" name="practice" :value="selectedPlan === 'crystal_10' ? 'Crystal Consultation' : 'Personal Consultation'">
                <input type="hidden" name="preferred_time" :value="activeDuration + ' min consultation'">

                {{-- Left Column: Session Plan & Consultation Details --}}
                <div class="lg:col-span-7 space-y-5">
                    <div class="da-book-card space-y-5">
                        <div class="flex flex-wrap items-center justify-between gap-3 pb-3.5 border-b border-[#EFE8F5]">
                            <div>
                                <h1 class="font-serif text-2xl sm:text-3xl font-semibold text-celestial leading-tight">
                                    Book Your Consultation
                                </h1>
                                <p class="text-xs text-ink-muted mt-1">
                                    Choose Your Session Plan &amp; Share Your Contact Details
                                </p>
                            </div>
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-[#F4EFF7] border border-[#C8A46B]/60 px-4 py-1.5 text-xs font-bold text-[#4A2852]">
                                <span x-text="activeDuration"></span> Min &bull; ₹<span x-text="activeFee.toLocaleString('en-IN')"></span>
                            </span>
                        </div>

                        {{-- Session Plan Picker (40 Min ₹1,100 vs 10 Min ₹250 Crystal Consultation) --}}
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-2.5">
                                1. Select Consultation Plan *
                            </label>
                            <div class="da-plan-grid">
                                <button
                                    type="button"
                                    @click="selectedPlan = 'personal_40'"
                                    :class="selectedPlan === 'personal_40' ? 'da-plan-card is-selected' : 'da-plan-card'"
                                >
                                    <div class="flex items-center justify-between gap-2 w-full">
                                        <span class="da-plan-card-title">Astrology &amp; Personal</span>
                                        <span class="da-plan-card-price">₹{{ number_format((float) $defaultFee, 0) }}</span>
                                    </div>
                                    <p class="da-plan-card-sub">
                                        {{ (int) $defaultDuration }} Min &bull; Full 1-on-1 astrology &amp; guidance
                                    </p>
                                </button>

                                <button
                                    type="button"
                                    @click="selectedPlan = 'crystal_10'"
                                    :class="selectedPlan === 'crystal_10' ? 'da-plan-card is-selected' : 'da-plan-card'"
                                >
                                    <div class="flex items-center justify-between gap-2 w-full">
                                        <span class="da-plan-card-title">Crystal Consultation</span>
                                        <span class="da-plan-card-price">₹{{ number_format((float) ($crystalFee ?? 250), 0) }}</span>
                                    </div>
                                    <p class="da-plan-card-sub">
                                        {{ (int) ($crystalDuration ?? 10) }} Min &bull; Quick crystal &amp; bracelet selection
                                    </p>
                                </button>
                            </div>
                        </div>

                        <div class="rounded-xl border border-[#EFE8F5] bg-ivory-soft/70 p-4 space-y-2 text-xs text-ink-muted">
                            <p class="font-semibold text-celestial">How Your Consultation Works</p>
                            <ul class="space-y-1.5 list-disc pl-4">
                                <li>Submit your preferred plan and contact details on this page.</li>
                                <li>Receive instant confirmation of your order by email and our team will contact you within 25-48 hours</li>
                                <li>Ankita Garg&apos;s team coordinates with you directly on WhatsApp/phone for your personal session.</li>
                            </ul>
                        </div>
                    </div>
                </div>

                {{-- Right Column: Client Details & Single Submit --}}
                <div class="lg:col-span-5 da-book-card space-y-4">
                    <h2 class="font-serif text-2xl font-semibold text-celestial pb-2 border-b border-[#EFE8F5]">Your Details</h2>

                    <div class="space-y-3">
                        <div>
                            <label for="booking_name" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Full Name *</label>
                            <input id="booking_name" name="name" type="text" value="{{ old('name', auth()->user()?->name) }}" required minlength="2" maxlength="120" class="input-luxury !py-2">
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label for="booking_email" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Email *</label>
                                <input id="booking_email" name="email" type="email" value="{{ old('email', auth()->user()?->email) }}" required class="input-luxury !py-2">
                            </div>
                            <div>
                                <label for="booking_phone" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Mobile *</label>
                                <input id="booking_phone" name="phone" type="tel" value="{{ old('phone', auth()->user()?->phone) }}" required minlength="7" class="input-luxury !py-2">
                            </div>
                        </div>

                        <div>
                            <label for="booking_message" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Notes / Birth Details (Optional)</label>
                            <textarea id="booking_message" name="message" rows="2" maxlength="4000" class="input-luxury !py-2 text-xs" placeholder="Share any specific questions or intentions...">{{ old('message') }}</textarea>
                        </div>

                        <div class="da-summary-box">
                            <div class="flex justify-between gap-2">
                                <span class="text-ink-muted">Session Plan:</span>
                                <strong class="text-celestial text-right" x-text="selectedPlan === 'crystal_10' ? 'Crystal Consultation (10 Min)' : 'Astrology & Personal (40 Min)'"></strong>
                            </div>
                            <div class="flex justify-between gap-2 pt-2 border-t border-[#E6DCEB]">
                                <span class="text-ink-muted font-medium">Consultation Fee:</span>
                                <strong class="text-celestial text-sm">₹<span x-text="activeFee.toLocaleString('en-IN')"></span></strong>
                            </div>
                        </div>

                        <div class="rounded-xl border border-[#C8A46B]/60 bg-lavender-band/60 px-3.5 py-2.5 flex items-center justify-between gap-2">
                            <div class="text-xs">
                                <span class="font-semibold text-celestial block">Razorpay Instant Payment</span>
                                <span class="text-[11px] text-ink-muted">UPI, Cards, NetBanking &amp; Wallets</span>
                            </div>
                            <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider {{ !empty($razorpay['is_demo']) ? 'bg-amber-100 text-amber-800 border border-amber-200' : (!empty($razorpay['is_test_key']) ? 'bg-[#F3EBF7] text-[#4A2852] border border-[#C8A46B]/60' : 'bg-emerald-100 text-emerald-800 border border-emerald-200') }}">
                                {{ !empty($razorpay['is_demo']) ? 'Demo Mode' : (!empty($razorpay['is_test_key']) ? 'Razorpay Test' : 'Live Razorpay') }}
                            </span>
                        </div>

                        <label class="flex items-start gap-2 text-xs text-ink-muted">
                            <input type="checkbox" name="consent" value="1" required class="mt-0.5 rounded border-[#EAE0F0] text-[#5B3A62]">
                            <span>I agree to the <a href="{{ route('pages.privacy') }}" class="underline text-[#5B3A62]">privacy policy</a> and receive booking email updates.</span>
                        </label>
                    </div>

                    <button
                        type="submit"
                        :disabled="submitting"
                        class="btn-primary btn-shimmer w-full justify-center py-3 text-sm disabled:opacity-60"
                    >
                        <span x-text="submitting ? 'Opening Razorpay...' : ('Pay Now with Razorpay (₹' + activeFee.toLocaleString('en-IN') + ')')"></span>
                    </button>
                </div>
            </form>
        </div>

        {{-- Interactive Razorpay Demo Checkout Simulator Modal (Used only in Demo Mode; Live/Test Mode opens checkout.razorpay.com) --}}
        <div x-show="demoModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-ink/60 backdrop-blur-sm">
            <div class="w-full max-w-md rounded-2xl bg-white border border-[#E6DCEB] shadow-2xl overflow-hidden">
                <div class="bg-[#2B1734] text-white px-5 py-4 flex items-center justify-between">
                    <div>
                        <span class="text-[10px] uppercase tracking-widest text-[#E6C792] font-semibold">Razorpay Demo Checkout</span>
                        <h3 class="font-serif text-xl font-semibold text-white">Crystal ऊर्जा Consultation</h3>
                    </div>
                    <div class="text-right">
                        <span class="text-[11px] text-white/75 block">Payable</span>
                        <strong class="text-base text-[#E6C792]">₹<span x-text="activeFee.toLocaleString('en-IN')"></span></strong>
                    </div>
                </div>
                <div class="p-5 space-y-4 text-xs">
                    <div class="rounded-xl bg-amber-50 border border-amber-200 px-3.5 py-2.5 text-amber-900">
                        <strong>Demo Test Mode Active:</strong> Click <em>Complete Demo Pay</em> to confirm your consultation booking, or configure live Razorpay keys in <code>.env</code> / Admin &rarr; Settings.
                    </div>
                    <div class="rounded-xl bg-ivory-soft border border-ivory-deep p-3 space-y-1 text-ink-muted">
                        <div><strong>Plan:</strong> <span class="text-celestial" x-text="selectedPlan === 'crystal_10' ? 'Crystal Consultation (10 Min)' : 'Astrology & Personal (40 Min)'"></span></div>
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
    </section>

    <script>
        function consultationSlotBooking(cfg) {
            return {
                selectedPlan: cfg.initialPlan === 'crystal_10' ? 'crystal_10' : 'personal_40',
                defaultFee: Number(cfg.defaultFee || 1100),
                defaultDuration: Number(cfg.defaultDuration || 40),
                crystalFee: Number(cfg.crystalFee || 250),
                crystalDuration: Number(cfg.crystalDuration || 10),
                razorpayEnabled: Boolean(cfg.razorpayEnabled),
                razorpayIsDemo: Boolean(cfg.razorpayIsDemo),
                submitting: false,
                paymentError: '',
                demoModalOpen: false,
                demoPayload: null,
                pendingFormEl: null,
                get activeFee() {
                    return this.selectedPlan === 'crystal_10' ? this.crystalFee : this.defaultFee;
                },
                get activeDuration() {
                    return this.selectedPlan === 'crystal_10' ? this.crystalDuration : this.defaultDuration;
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
                async submitWithRazorpay(e) {
                    this.paymentError = '';
                    const formEl = e.target;
                    if (!formEl.reportValidity()) {
                        return;
                    }
                    if (!this.razorpayEnabled) {
                        formEl.submit();
                        return;
                    }

                    this.submitting = true;
                    this.pendingFormEl = formEl;

                    try {
                        const res = await fetch(cfg.razorpayOrderUrl, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': this.csrfToken(),
                            },
                            body: JSON.stringify({
                                consultation_plan: this.selectedPlan,
                                practice: this.selectedPlan === 'crystal_10' ? 'Crystal Consultation' : 'Personal Consultation',
                            }),
                        });
                        const data = await res.json();
                        if (!res.ok || !data.ok) {
                            this.paymentError = data.message || 'Could not initiate Razorpay consultation payment.';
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
                        this.paymentError = 'Unable to connect to Razorpay gateway. Please try again.';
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
                        this.paymentError = 'Failed to load Razorpay Checkout SDK.';
                        this.submitting = false;
                        return;
                    }

                    const payload = this.collectFormObject(formEl);
                    const self = this;
                    const planTitle = this.selectedPlan === 'crystal_10'
                        ? 'Crystal Consultation (10 Min)'
                        : 'Astrology & Personal Consultation (40 Min)';

                    try {
                        const rzp = new window.Razorpay({
                            key: orderData.key_id,
                            amount: orderData.amount,
                            currency: orderData.currency || 'INR',
                            name: 'Crystal ऊर्जा',
                            description: planTitle,
                            order_id: orderData.order_id,
                            remember_customer: false,
                            prefill: {
                                name: payload.name || '',
                                email: payload.email || '',
                                contact: payload.phone || '',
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
                            self.paymentError = resp?.error?.description || 'Razorpay payment failed or was cancelled.';
                            self.submitting = false;
                        });
                        rzp.open();
                    } catch (sdkErr) {
                        this.paymentError = sdkErr?.message || 'Unable to launch Razorpay checkout popup.';
                        this.submitting = false;
                    }
                },
                async verifyRazorpaySignature(rzpResponse) {
                    const formObj = this.collectFormObject(this.pendingFormEl);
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
                            this.paymentError = firstErr;
                            this.demoModalOpen = false;
                            this.submitting = false;
                            return;
                        }
                        window.location.href = data.redirect_url;
                    } catch (e) {
                        this.paymentError = 'Payment verification request failed.';
                        this.demoModalOpen = false;
                        this.submitting = false;
                    }
                },
            };
        }
    </script>
@endsection
