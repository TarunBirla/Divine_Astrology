@extends('layouts.app')

@section('title', 'Book Astrology & Crystal Session — Divine Aura')
@section('meta_description', 'Schedule a 40-min astrology consultation (₹1,100) or 10-min crystal consultation (₹250) online with Divine Aura.')
@section('meta_keywords', 'book astrology consultation India, crystal consultation 250, 40 min astrology session, numerology reading, Divine Aura booking')

@push('meta')
    @php
        $serviceLd = [
            '@context' => 'https://schema.org',
            '@type' => 'Service',
            'name' => 'Astrology (40 Min) & Crystal (10 Min) Consultation',
            'provider' => ['@type' => 'Organization', 'name' => 'Divine Aura'],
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

            <form method="POST" action="{{ route('booking.store') }}" class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                @csrf
                <input type="hidden" name="consultation_plan" :value="selectedPlan">
                <input type="hidden" name="practice" :value="selectedPlan === 'crystal_10' ? 'Crystal Consultation' : 'Personal Consultation'">
                <input type="hidden" name="slot_id" :value="selectedSlot ? selectedSlot.id : ''">
                <input type="hidden" name="preferred_time" :value="selectedSlot ? ((selectedPlan === 'crystal_10' ? selectedSlot.start_time : selectedSlot.time_range) + ' (' + activeDuration + ' min)') : ('Flexible (' + activeDuration + ' min)')">

                {{-- Left Column: Session Plan, Date, Slots & Payment --}}
                <div class="lg:col-span-7 space-y-5">
                    <div class="bg-white border border-[#E6DCEB] rounded-2xl p-5 sm:p-6 shadow-card space-y-5">
                        <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-[#EFE8F5]">
                            <div>
                                <h1 class="font-serif text-2xl sm:text-3xl font-semibold text-celestial leading-tight">
                                    Book Your Consultation
                                </h1>
                                <p class="text-xs text-ink-muted mt-0.5">
                                    Choose Session Plan, Date &amp; Available Slot
                                </p>
                            </div>
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-lavender-band border border-[#C8A46B]/50 px-3.5 py-1.5 text-xs font-bold text-[#5B3A62]">
                                <span x-text="activeDuration"></span> Min &bull; ₹<span x-text="activeFee.toLocaleString('en-IN')"></span>
                            </span>
                        </div>

                        {{-- Session Plan Picker (40 Min ₹1,100 vs 10 Min ₹250 Crystal Consultation) --}}
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-2">
                                1. Select Consultation Plan *
                            </label>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <button
                                    type="button"
                                    @click="selectedPlan = 'personal_40'"
                                    :class="selectedPlan === 'personal_40'
                                        ? 'bg-[#5B3A62] text-white border-[#5B3A62] shadow-md ring-2 ring-[#C8A46B]/50'
                                        : 'bg-ivory-soft/60 text-ink border-[#E6DCEB] hover:border-[#C8A46B]'"
                                    class="rounded-xl border p-3.5 text-left transition cursor-pointer"
                                >
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-sm font-serif font-semibold">Astrology &amp; Personal</span>
                                        <span class="text-xs font-bold shrink-0">₹{{ number_format((float) $defaultFee, 0) }}</span>
                                    </div>
                                    <p class="mt-1 text-[11px]" :class="selectedPlan === 'personal_40' ? 'text-white/85' : 'text-ink-muted'">
                                        {{ (int) $defaultDuration }} Min &bull; Full 1-on-1 astrology &amp; guidance
                                    </p>
                                </button>

                                <button
                                    type="button"
                                    @click="selectedPlan = 'crystal_10'"
                                    :class="selectedPlan === 'crystal_10'
                                        ? 'bg-[#5B3A62] text-white border-[#5B3A62] shadow-md ring-2 ring-[#C8A46B]/50'
                                        : 'bg-ivory-soft/60 text-ink border-[#E6DCEB] hover:border-[#C8A46B]'"
                                    class="rounded-xl border p-3.5 text-left transition cursor-pointer"
                                >
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-sm font-serif font-semibold">Crystal Consultation</span>
                                        <span class="text-xs font-bold shrink-0">₹{{ number_format((float) ($crystalFee ?? 250), 0) }}</span>
                                    </div>
                                    <p class="mt-1 text-[11px]" :class="selectedPlan === 'crystal_10' ? 'text-white/85' : 'text-ink-muted'">
                                        {{ (int) ($crystalDuration ?? 10) }} Min &bull; Quick crystal &amp; bracelet selection
                                    </p>
                                </button>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-12 gap-4 items-end">
                            <div class="sm:col-span-5">
                                <label for="preferred_date" class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1.5">
                                    Preferred Date *
                                </label>
                                <input
                                    id="preferred_date"
                                    name="preferred_date"
                                    type="date"
                                    min="{{ $minDate }}"
                                    x-model="selectedDate"
                                    @change="loadSlots()"
                                    required
                                    class="input-luxury !py-2.5 text-sm"
                                >
                            </div>

                            @if ($upcomingDates->isNotEmpty())
                                <div class="sm:col-span-7">
                                    <span class="block text-[10px] font-semibold uppercase tracking-wider text-ink-subtle mb-1.5">Quick Dates</span>
                                    <div class="flex flex-wrap gap-1.5">
                                        @foreach ($upcomingDates->take(5) as $dStr)
                                            <button
                                                type="button"
                                                @click="selectedDate = @js($dStr); loadSlots()"
                                                :class="selectedDate === @js($dStr) ? 'bg-[#5B3A62] text-white border-[#5B3A62]' : 'bg-ivory-soft text-ink border-[#E6DCEB] hover:border-[#C8A46B]'"
                                                class="rounded-lg border px-2.5 py-1.5 text-[11px] font-semibold transition cursor-pointer"
                                            >
                                                {{ \Carbon\Carbon::parse($dStr)->format('d M') }}
                                            </button>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>

                        {{-- Date-Wise Time Slots Grid --}}
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted">
                                    Available Time Slots (IST) *
                                </label>
                                <span x-show="loadingSlots" class="text-[11px] text-champagne-dark font-medium">Checking slots...</span>
                            </div>

                            <template x-if="slots.length > 0">
                                <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5">
                                    <template x-for="slot in slots" :key="slot.id">
                                        <button
                                            type="button"
                                            :disabled="slot.is_booked"
                                            @click="if (!slot.is_booked) selectedSlot = slot"
                                            :class="slot.is_booked
                                                ? 'bg-red-50/70 border-red-200 text-red-400 cursor-not-allowed opacity-75'
                                                : (selectedSlot && selectedSlot.id === slot.id
                                                    ? 'bg-[#5B3A62] text-white border-[#5B3A62] shadow-md ring-2 ring-[#C8A46B]/50'
                                                    : 'bg-white border-[#E6DCEB] text-ink hover:border-[#C8A46B] hover:bg-[#FAF7F2] cursor-pointer')"
                                            class="rounded-xl border p-3 text-left transition flex flex-col justify-between gap-1"
                                        >
                                            <div class="flex items-center justify-between gap-1">
                                                <span class="text-xs font-bold" x-text="slot.start_time"></span>
                                                <template x-if="slot.is_booked">
                                                    <span class="rounded-full bg-red-100 text-red-700 px-2 py-0.5 text-[9px] font-bold uppercase tracking-wider">Booked</span>
                                                </template>
                                                <template x-if="!slot.is_booked">
                                                    <span class="text-[10px] font-semibold opacity-80" x-text="(selectedPlan === 'crystal_10' ? crystalDuration : slot.duration_minutes) + 'm'"></span>
                                                </template>
                                            </div>
                                            <span class="text-[11px] font-semibold" :class="slot.is_booked ? 'line-through' : ''" x-text="'₹' + Number(selectedPlan === 'crystal_10' ? crystalFee : slot.price).toLocaleString('en-IN')"></span>
                                        </button>
                                    </template>
                                </div>
                            </template>

                            <template x-if="!loadingSlots && slots.length === 0">
                                <div class="rounded-xl border border-dashed border-[#C8A46B]/60 bg-ivory-soft/70 p-4 text-xs text-ink-muted">
                                    No pre-scheduled slots are set for this date yet — submit your request and our team will confirm your preferred <span x-text="activeDuration"></span>-minute session (₹<span x-text="activeFee.toLocaleString('en-IN')"></span>) via email &amp; WhatsApp.
                                </div>
                            </template>
                        </div>
                    </div>

                    {{-- Payment Box (₹1,100 or ₹250 Consultation Fee) --}}
                    <div class="bg-white border border-[#E6DCEB] rounded-2xl p-5 sm:p-6 shadow-card">
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                            <h2 class="font-serif text-xl font-semibold text-celestial">Consultation Payment (₹<span x-text="activeFee.toLocaleString('en-IN')"></span>)</h2>
                            <span class="text-[11px] font-medium text-champagne-dark">Confirmation sent to Customer &amp; Admin Email</span>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-center text-xs">
                            <div class="rounded-xl bg-lavender-band/70 border border-[#E6DCEB] p-3.5 space-y-1">
                                <p class="font-semibold text-celestial">Manual UPI / Bank Payment</p>
                                <p class="text-ink-muted">UPI ID: <strong class="text-celestial select-all">{{ $upiId }}</strong></p>
                                <p class="text-[11px] text-ink-subtle">Pay ₹<span x-text="activeFee.toLocaleString('en-IN')"></span> for the <span x-text="activeDuration"></span>-min slot &amp; share UTR reference (optional).</p>
                            </div>
                            <div>
                                <label for="payment_reference" class="block text-[11px] font-semibold uppercase tracking-wider text-ink-muted mb-1">
                                    UPI / Transaction Reference (Optional)
                                </label>
                                <input id="payment_reference" name="payment_reference" type="text" value="{{ old('payment_reference') }}" placeholder="Enter UTR / Transaction ID" class="input-luxury !py-2.5 text-xs">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Right Column: Client Details & Single Submit --}}
                <div class="lg:col-span-5 bg-white border border-[#E6DCEB] rounded-2xl p-5 sm:p-6 shadow-luxury space-y-4">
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

                        <div class="rounded-xl bg-ivory-soft border border-[#E6DCEB] p-3 text-xs space-y-1">
                            <div class="flex justify-between gap-2">
                                <span class="text-ink-muted">Session Plan:</span>
                                <strong class="text-celestial text-right" x-text="selectedPlan === 'crystal_10' ? 'Crystal Consultation (10 Min)' : 'Astrology & Personal (40 Min)'"></strong>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-ink-muted">Selected Date:</span>
                                <strong class="text-celestial" x-text="selectedDate || '—'"></strong>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-ink-muted">Selected Slot:</span>
                                <strong class="text-celestial" x-text="selectedSlot ? (selectedPlan === 'crystal_10' ? (selectedSlot.start_time + ' (10 min)') : selectedSlot.time_range) : (slots.length > 0 ? 'Choose a slot' : ('Flexible (' + activeDuration + ' min)'))"></strong>
                            </div>
                            <div class="flex justify-between pt-1 border-t border-[#E6DCEB]">
                                <span class="text-ink-muted">Consultation Fee:</span>
                                <strong class="text-celestial">₹<span x-text="activeFee.toLocaleString('en-IN')"></span></strong>
                            </div>
                        </div>

                        <label class="flex items-start gap-2 text-xs text-ink-muted">
                            <input type="checkbox" name="consent" value="1" required class="mt-0.5 rounded border-[#EAE0F0] text-[#5B3A62]">
                            <span>I agree to the <a href="{{ route('pages.privacy') }}" class="underline text-[#5B3A62]">privacy policy</a> and receive booking email updates.</span>
                        </label>
                    </div>

                    <button
                        type="submit"
                        :disabled="slots.length > 0 && !selectedSlot"
                        class="btn-primary btn-shimmer w-full justify-center py-3 text-sm"
                    >
                        <span x-text="(slots.length > 0 && !selectedSlot) ? 'Select an Available Time Slot First' : 'Confirm & Book Consultation (₹' + activeFee.toLocaleString('en-IN') + ')'"></span>
                    </button>
                </div>
            </form>
        </div>
    </section>

    <script>
        function consultationSlotBooking(cfg) {
            const initialSlots = Array.isArray(cfg.initialSlots) ? cfg.initialSlots : [];
            const preselected = cfg.initialSlotId
                ? initialSlots.find(s => s.id === cfg.initialSlotId && !s.is_booked)
                : (initialSlots.find(s => !s.is_booked) || null);

            return {
                selectedPlan: cfg.initialPlan === 'crystal_10' ? 'crystal_10' : 'personal_40',
                selectedDate: cfg.initialDate || cfg.minDate,
                slots: initialSlots,
                selectedSlot: preselected,
                loadingSlots: false,
                defaultFee: Number(cfg.defaultFee || 1100),
                defaultDuration: Number(cfg.defaultDuration || 40),
                crystalFee: Number(cfg.crystalFee || 250),
                crystalDuration: Number(cfg.crystalDuration || 10),
                get activeFee() {
                    if (this.selectedPlan === 'crystal_10') {
                        return this.crystalFee;
                    }
                    return this.selectedSlot ? Number(this.selectedSlot.price) : this.defaultFee;
                },
                get activeDuration() {
                    if (this.selectedPlan === 'crystal_10') {
                        return this.crystalDuration;
                    }
                    return this.selectedSlot ? Number(this.selectedSlot.duration_minutes) : this.defaultDuration;
                },
                async loadSlots() {
                    if (!this.selectedDate) return;
                    this.loadingSlots = true;
                    this.selectedSlot = null;
                    try {
                        const res = await fetch(`${cfg.slotsEndpoint}?date=${encodeURIComponent(this.selectedDate)}`);
                        const data = await res.json();
                        this.slots = Array.isArray(data.slots) ? data.slots : [];
                        this.selectedSlot = this.slots.find(s => !s.is_booked) || null;
                    } catch (e) {
                        this.slots = [];
                    } finally {
                        this.loadingSlots = false;
                    }
                },
            };
        }
    </script>
@endsection
