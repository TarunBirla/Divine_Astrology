@extends('layouts.app')

@section('title', 'Request an Appointment — Divine Astrology')
@section('meta_description', 'Take the first step towards clarity and connection. Request a personal numerology, tarot, crystal, or healing consultation.')

@section('content')
    {{-- Page Intro Hero Band --}}
    <section class="bg-lavender-band section-band-compact text-center px-4 border-b border-[#E6DCEB]">
        <div class="max-w-3xl mx-auto">
            <div class="flex justify-center">
                <x-breadcrumb :items="[['label' => 'Request a Consultation']]" />
            </div>
            <div class="mt-6">
                <span class="eyebrow-label justify-center">
                    <i data-lucide="sparkles" class="w-3.5 h-3.5"></i>
                    Request a Consultation
                </span>
            </div>
            <h1 class="mt-3 font-serif text-4xl sm:text-5xl lg:text-6xl font-medium text-ink">A moment, just for you</h1>
            <p class="mt-3 text-sm sm:text-base text-ink-muted max-w-xl mx-auto">
                Take the first step towards clarity and connection. Your session begins with a simple request.
            </p>
        </div>
    </section>

    {{-- 4-Step Consultation Wizard --}}
    <section class="bg-cream-band section-band px-4" x-data="bookingWizard({
        initialPractice: @js(old('practice', '')),
        initialDate: @js(old('preferred_date', '')),
        initialTime: @js(old('preferred_time', 'Flexible')),
        initialName: @js(old('name', auth()->user()?->name ?? '')),
        initialEmail: @js(old('email', auth()->user()?->email ?? '')),
        initialPhone: @js(old('phone', auth()->user()?->phone ?? '')),
        initialMessage: @js(old('message', '')),
        hasErrors: {{ $errors->any() ? 'true' : 'false' }},
    })">
        <div class="max-w-3xl mx-auto">
            {{-- Progress Steps --}}
            <div class="flex flex-wrap items-center justify-center gap-3 sm:gap-8 mb-8 text-[11px] sm:text-xs text-ink-muted">
                <button type="button" @click="goStep(1)" :class="step === 1 ? 'text-[#5B3A62] font-semibold' : ''">1. Your practice</button>
                <button type="button" @click="if (practice) goStep(2)" :class="step === 2 ? 'text-[#5B3A62] font-semibold' : ''">2. Your preference</button>
                <button type="button" @click="if (practice && preferred_date) goStep(3)" :class="step === 3 ? 'text-[#5B3A62] font-semibold' : ''">3. Your details</button>
                <button type="button" @click="if (canReview()) goStep(4)" :class="step === 4 ? 'text-[#5B3A62] font-semibold' : ''">4. Review</button>
            </div>

            @if ($errors->any())
                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-700">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Centered Form Panel --}}
            <form method="POST" action="{{ route('booking.store') }}" class="bg-white border border-[#E6DCEB] rounded-lg p-5 sm:p-9 shadow-luxury">
                @csrf
                <input type="hidden" name="practice" :value="practice">

                {{-- STEP 1: Practice --}}
                <div x-show="step === 1">
                    <h2 class="font-serif text-2xl sm:text-3xl font-medium text-ink">Which practice speaks to you?</h2>
                    <p class="mt-1 text-xs text-ink-muted mb-6">Choose the service you would like to explore.</p>

                    <div class="space-y-3">
                        @foreach ($practices as $item)
                            <button
                                type="button"
                                @click="practice = @js($item['key'])"
                                :aria-pressed="practice === @js($item['key'])"
                                :class="practice === @js($item['key']) ? 'bg-lavender-band border-[#5B3A62] text-[#5B3A62]' : 'bg-white border-[#EAE0F0] hover:bg-[#FAF7F2]'"
                                class="w-full min-h-[72px] rounded-md border px-4 sm:px-5 py-3.5 flex items-center justify-between gap-4 text-left transition"
                            >
                                <div class="flex items-center gap-3.5 min-w-0">
                                    <span class="h-9 w-9 rounded-full bg-cream-band border border-[#EAE0F0] flex items-center justify-center text-[#5B3A62] shrink-0">
                                        <i data-lucide="{{ $item['icon'] }}" class="w-4 h-4"></i>
                                    </span>
                                    <div class="min-w-0">
                                        <span class="block text-sm font-semibold text-ink">{{ $item['key'] }}</span>
                                        <span class="block text-xs text-ink-muted line-clamp-1">{{ $item['desc'] }}</span>
                                    </div>
                                </div>
                                <span class="text-sm font-semibold text-[#5B3A62] shrink-0" x-text="practice === @js($item['key']) ? '✓' : '→'"></span>
                            </button>
                        @endforeach
                    </div>

                    <div class="mt-7 flex justify-end">
                        <button
                            type="button"
                            @click="if (practice) step = 2"
                            :disabled="!practice"
                            class="btn-primary btn-shimmer px-7 py-2.5 text-sm w-full sm:w-auto justify-center"
                        >
                            Continue &rarr;
                        </button>
                    </div>
                </div>

                {{-- STEP 2: Preference --}}
                <div x-show="step === 2" x-cloak>
                    <h2 class="font-serif text-2xl sm:text-3xl font-medium text-ink">Your preferred date</h2>

                    <div class="my-5 bg-lavender-band border-l-2 border-[#C8A46B] px-5 py-4 text-xs leading-relaxed text-[#5B3A62]">
                        Availability will be agreed directly with Ankita Garg. Your selection is a preference, not a reserved time slot.
                    </div>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-medium text-ink mb-1.5">Consultation mode</label>
                            <input type="text" readonly value="Online — arrangements agreed after your request" class="input-luxury bg-cream-band/60 text-ink-muted">
                        </div>

                        <div>
                            <label for="preferred_date" class="block text-xs font-medium text-ink mb-1.5">Preferred date *</label>
                            <input id="preferred_date" name="preferred_date" type="date" min="{{ $minDate }}" x-model="preferred_date" required class="input-luxury">
                        </div>

                        <div>
                            <label for="preferred_time" class="block text-xs font-medium text-ink mb-1.5">Preferred time of day (India Standard Time) *</label>
                            <select id="preferred_time" name="preferred_time" x-model="preferred_time" class="input-luxury">
                                <option value="Flexible">Flexible</option>
                                <option value="Morning">Morning</option>
                                <option value="Afternoon">Afternoon</option>
                                <option value="Evening">Evening</option>
                            </select>
                        </div>

                        <p class="text-xs text-ink-muted pt-1">
                            Exact session time and duration will be confirmed together.
                        </p>
                    </div>

                    <div class="mt-7 flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-3">
                        <button type="button" @click="step = 1" class="btn-secondary px-5 py-2.5 text-sm justify-center">&larr; Back</button>
                        <button type="button" @click="if (preferred_date) step = 3" :disabled="!preferred_date" class="btn-primary btn-shimmer px-7 py-2.5 text-sm justify-center">
                            Continue &rarr;
                        </button>
                    </div>
                </div>

                {{-- STEP 3: Details --}}
                <div x-show="step === 3" x-cloak>
                    <h2 class="font-serif text-2xl sm:text-3xl font-medium text-ink">A little about you</h2>

                    <div class="mt-5 space-y-4">
                        <div>
                            <label for="booking_name" class="block text-xs font-medium text-ink mb-1.5">Full name *</label>
                            <input id="booking_name" name="name" type="text" x-model="name" required minlength="2" maxlength="120" class="input-luxury">
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="booking_email" class="block text-xs font-medium text-ink mb-1.5">Email address *</label>
                                <input id="booking_email" name="email" type="email" x-model="email" required class="input-luxury">
                            </div>
                            <div>
                                <label for="booking_phone" class="block text-xs font-medium text-ink mb-1.5">Mobile number *</label>
                                <input id="booking_phone" name="phone" type="tel" x-model="phone" required minlength="7" class="input-luxury">
                            </div>
                        </div>

                        <div>
                            <label for="booking_message" class="block text-xs font-medium text-ink mb-1.5">What would you like to explore? (optional)</label>
                            <textarea id="booking_message" name="message" rows="4" x-model="message" maxlength="4000" class="input-luxury" placeholder="Share any questions or intentions you would like to focus on..."></textarea>
                        </div>

                        <label class="flex items-start gap-2.5 text-xs text-ink-muted pt-1">
                            <input type="checkbox" name="consent" value="1" x-model="consent" required class="mt-0.5 rounded border-[#EAE0F0] text-[#5B3A62]">
                            <span>I agree to the <a href="{{ route('pages.privacy') }}" class="underline text-[#5B3A62]">privacy policy</a> and consent to being contacted about my consultation request.</span>
                        </label>
                    </div>

                    <div class="mt-7 flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-3">
                        <button type="button" @click="step = 2" class="btn-secondary px-5 py-2.5 text-sm justify-center">&larr; Back</button>
                        <button type="button" @click="if (canReview()) step = 4" :disabled="!canReview()" class="btn-primary btn-shimmer px-7 py-2.5 text-sm justify-center">
                            Continue &rarr;
                        </button>
                    </div>
                </div>

                {{-- STEP 4: Review & Submit --}}
                <div x-show="step === 4" x-cloak>
                    <h2 class="font-serif text-2xl sm:text-3xl font-medium text-ink">Review your request</h2>

                    <div class="mt-5 rounded-md bg-lavender-band/70 border border-[#EAE0F0] p-5 space-y-3 text-xs">
                        <div class="flex justify-between gap-4"><span class="text-ink-muted">Service</span><strong class="text-ink text-right" x-text="practice"></strong></div>
                        <div class="flex justify-between gap-4"><span class="text-ink-muted">Mode</span><strong class="text-ink text-right">Online</strong></div>
                        <div class="flex justify-between gap-4"><span class="text-ink-muted">Preferred date</span><strong class="text-ink text-right" x-text="preferred_date"></strong></div>
                        <div class="flex justify-between gap-4"><span class="text-ink-muted">Preferred time (IST)</span><strong class="text-ink text-right" x-text="preferred_time"></strong></div>
                        <div class="flex justify-between gap-4"><span class="text-ink-muted">Name</span><strong class="text-ink text-right" x-text="name"></strong></div>
                        <div class="flex justify-between gap-4"><span class="text-ink-muted">Email</span><strong class="text-ink text-right break-all" x-text="email"></strong></div>
                        <div class="flex justify-between gap-4"><span class="text-ink-muted">Mobile</span><strong class="text-ink text-right" x-text="phone"></strong></div>
                    </div>

                    <template x-if="message.trim().length > 0">
                        <div class="mt-4 text-xs text-ink-muted bg-cream-band p-4 rounded-md border border-[#EAE0F0]">
                            <strong class="block text-ink mb-1">Your Notes:</strong>
                            <p x-text="message"></p>
                        </div>
                    </template>

                    <div class="my-5 bg-lavender-band border-l-2 border-[#C8A46B] px-5 py-4 text-xs leading-relaxed text-[#5B3A62]">
                        No payment is collected at this stage. Your appointment is only confirmed once timing, fees, and details have been agreed with Ankita Garg.
                    </div>

                    <div class="mt-7 flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-3">
                        <button type="button" @click="step = 3" class="btn-secondary px-5 py-2.5 text-sm justify-center">&larr; Back</button>
                        <button type="submit" class="btn-primary btn-shimmer px-6 py-3 text-sm justify-center">
                            Send Appointment Request &rarr;
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </section>

    <script>
        function bookingWizard(cfg) {
            return {
                step: cfg.hasErrors ? 3 : 1,
                practice: cfg.initialPractice || '',
                preferred_date: cfg.initialDate || '',
                preferred_time: cfg.initialTime || 'Flexible',
                name: cfg.initialName || '',
                email: cfg.initialEmail || '',
                phone: cfg.initialPhone || '',
                message: cfg.initialMessage || '',
                consent: false,
                goStep(n) {
                    this.step = n;
                },
                canReview() {
                    return this.practice && this.preferred_date && this.name.trim().length >= 2 && this.email.trim() !== '' && this.phone.trim().length >= 7 && this.consent;
                },
            };
        }
    </script>
@endsection
