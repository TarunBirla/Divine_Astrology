@extends('layouts.app')

@section('title', 'Contact Us & Mobile App — Crystal ऊर्जा')

@section('content')
    @php
        $whatsappDigits = config('divine.whatsapp_number', '919575370343');
        $whatsappDisplay = config('divine.whatsapp_display', '+91 95753 70343');
    @endphp

    <div
        data-contact-pwa
        x-data="{
            pwaModalOpen: false,
            platformTab: (/iPad|iPhone|iPod/.test(navigator.userAgent)) ? 'ios' : 'android',
            canInstallPrompt: !!(window.daPwaState && window.daPwaState.deferredPrompt),
            installStatus: '',
            init() {
                window.addEventListener('da-pwa-ready', () => { this.canInstallPrompt = true; });
                window.addEventListener('da-open-pwa-modal', () => { this.pwaModalOpen = true; });
                window.addEventListener('da-pwa-installed', () => {
                    this.canInstallPrompt = false;
                    this.installStatus = 'App installed successfully! You can launch Crystal ऊर्जा from your home screen.';
                });
            },
            async triggerInstall() {
                if (typeof window.daTriggerPwaInstall !== 'function') {
                    this.installStatus = 'Follow the quick steps below to add the app to your home screen.';
                    return;
                }
                const res = await window.daTriggerPwaInstall();
                if (res === 'accepted') {
                    this.installStatus = 'App installed! Check your home screen or app drawer.';
                } else if (res === 'manual') {
                    this.installStatus = 'Automatic prompt is unavailable here—follow the 3 simple steps below.';
                }
            }
        }"
        @keydown.escape.window="pwaModalOpen = false"
    >
        <div class="bg-ivory-soft border-b border-ivory-deep py-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <x-breadcrumb :items="[['label' => 'Contact Us']]" />
                <h1 class="mt-4 font-serif text-4xl sm:text-5xl font-semibold text-celestial">Contact Crystal ऊर्जा</h1>
                <p class="mt-2 text-sm sm:text-base text-ink-muted">Have a question about crystals, orders, consultations, or installing our mobile app? We are here to assist.</p>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
                <div class="lg:col-span-5 space-y-6">
                    <div class="card-luxury p-6">
                        <h2 class="font-serif text-2xl font-semibold text-celestial">Reach Our Sanctuary</h2>
                        <div class="mt-5 space-y-4 text-sm text-ink-muted">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-champagne-dark">Email</p>
                                <p class="mt-0.5 text-celestial font-medium">{{ $supportEmail }}</p>
                            </div>
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-champagne-dark">Phone &amp; WhatsApp</p>
                                <a href="https://wa.me/{{ $whatsappDigits }}?text={{ urlencode('Namaste Crystal ऊर्जा, I would like assistance.') }}" target="_blank" rel="noopener" class="mt-0.5 inline-flex items-center gap-2 text-celestial font-semibold hover:underline">
                                    {{ $whatsappDisplay }}
                                    <span class="text-[11px] rounded-full bg-emerald-100 text-emerald-800 px-2 py-0.5 font-medium">WhatsApp Chat &rarr;</span>
                                </a>
                            </div>
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-champagne-dark">Studios</p>
                                <p class="mt-0.5 text-celestial font-medium">{{ $storeAddress }}</p>
                            </div>
                        </div>
                    </div>

                    {{-- PWA Mobile App Install Card --}}
                    <div class="rounded-2xl border border-[#C8A46B]/50 bg-lavender-band p-6 shadow-card">
                        <div class="flex items-start gap-4">
                            <img src="{{ asset('images/icons/icon-192.png') }}?v=2" width="56" height="56" alt="Crystal ऊर्जा App Icon" class="h-14 w-14 rounded-2xl border border-[#C8A46B]/60 shadow-sm shrink-0 object-cover">
                            <div>
                                <span class="text-[10px] font-semibold uppercase tracking-[0.2em] text-[#A68249]">App</span>
                                <h2 class="mt-1 font-serif text-2xl font-semibold text-[#5B3A62]">Install Crystal ऊर्जा App</h2>
                                <p class="mt-1.5 text-xs leading-relaxed text-ink-muted">
                                    Use Crystal ऊर्जा like a native mobile app on Android &amp; iPhone with fast one-tap home screen launch.
                                </p>
                            </div>
                        </div>
                        <div class="mt-5 flex flex-wrap gap-3">
                            <button
                                type="button"
                                @click="pwaModalOpen = true"
                                class="btn-primary btn-shimmer w-full sm:w-auto justify-center inline-flex items-center gap-2 text-xs px-5 py-2.5"
                            >
                                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                    <polyline points="7 10 12 15 17 10"/>
                                    <line x1="12" y1="15" x2="12" y2="3"/>
                                </svg>
                                <span>Install App Guide (Android &amp; iOS)</span>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-7 card-luxury p-8">
                    <h2 class="font-serif text-2xl font-semibold text-celestial mb-5">Send a Message</h2>

                    @if ($errors->any())
                        <div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">{{ $errors->first() }}</div>
                    @endif

                    <form method="POST" action="{{ route('contact.submit') }}" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @csrf
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Full Name *</label>
                            <input type="text" name="name" value="{{ old('name') }}" required class="input-luxury">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Email *</label>
                            <input type="email" name="email" value="{{ old('email') }}" required class="input-luxury">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Phone</label>
                            <input type="text" name="phone" value="{{ old('phone') }}" class="input-luxury">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Subject *</label>
                            <input type="text" name="subject" value="{{ old('subject') }}" required class="input-luxury">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold uppercase tracking-wider text-ink-muted mb-1">Message *</label>
                            <textarea name="message" rows="4" required class="input-luxury">{{ old('message') }}</textarea>
                        </div>
                        <div class="sm:col-span-2">
                            <button type="submit" class="btn-primary btn-shimmer">Send Enquiry</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- PWA Install Guide Modal (Android & iOS) --}}
        <div
            x-show="pwaModalOpen"
            x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#1F1024]/75 backdrop-blur-sm"
            @click.self="pwaModalOpen = false"
            role="dialog"
            aria-modal="true"
            aria-labelledby="pwa-modal-title"
        >
            <div class="relative w-full max-w-xl rounded-2xl bg-white p-6 sm:p-8 shadow-2xl border border-[#C8A46B]/50">
                <div class="flex items-start justify-between gap-4 pb-4 border-b border-ivory-deep">
                    <div class="flex items-center gap-3">
                        <img src="{{ asset('images/icons/icon-192.png') }}?v=2" width="44" height="44" alt="Crystal ऊर्जा" class="h-11 w-11 rounded-xl border border-[#C8A46B]/50 object-cover">
                        <div>
                            <span class="text-[10px] font-semibold uppercase tracking-[0.2em] text-[#A68249]">Install Mobile App</span>
                            <h3 id="pwa-modal-title" class="font-serif text-2xl font-semibold text-[#5B3A62]">Add Crystal ऊर्जा to Home Screen</h3>
                        </div>
                    </div>
                    <button type="button" @click="pwaModalOpen = false" class="p-2 rounded-full hover:bg-lavender-band text-[#5B3A62]" aria-label="Close modal">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>

                {{-- Platform Switch Tabs --}}
                <div class="mt-5 grid grid-cols-2 gap-2 rounded-xl bg-ivory-soft p-1.5 border border-ivory-deep">
                    <button
                        type="button"
                        @click="platformTab = 'android'"
                        :class="platformTab === 'android' ? 'bg-[#5B3A62] text-white shadow-sm' : 'text-ink-muted hover:text-celestial'"
                        class="rounded-lg py-2 px-3 text-xs font-semibold transition"
                    >
                        Android (Chrome / Edge)
                    </button>
                    <button
                        type="button"
                        @click="platformTab = 'ios'"
                        :class="platformTab === 'ios' ? 'bg-[#5B3A62] text-white shadow-sm' : 'text-ink-muted hover:text-celestial'"
                        class="rounded-lg py-2 px-3 text-xs font-semibold transition"
                    >
                        iOS (iPhone &amp; iPad Safari)
                    </button>
                </div>

                <template x-if="installStatus">
                    <div class="mt-4 rounded-xl border border-[#C8A46B]/40 bg-lavender-band/70 px-4 py-2.5 text-xs font-medium text-[#5B3A62]" x-text="installStatus"></div>
                </template>

                {{-- Android Instructions --}}
                <div x-show="platformTab === 'android'" class="mt-5 space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl bg-cream-band border border-ivory-deep p-4">
                        <div class="text-xs text-ink-muted">
                            <strong class="block text-sm text-celestial">One-Tap Install (Supported Browsers)</strong>
                            Works on Android Chrome, Edge, Samsung Internet &amp; Desktop Chrome.
                        </div>
                        <button
                            type="button"
                            @click="triggerInstall()"
                            class="btn-primary btn-shimmer inline-flex items-center gap-2 text-xs px-4 py-2"
                        >
                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                <polyline points="7 10 12 15 17 10"/>
                                <line x1="12" y1="15" x2="12" y2="3"/>
                            </svg>
                            <span>Install App Now</span>
                        </button>
                    </div>

                    <ol class="space-y-3 text-xs sm:text-sm text-ink">
                        <li class="flex items-start gap-3 rounded-xl border border-ivory-deep/80 p-3 bg-white">
                            <span class="h-6 w-6 rounded-full bg-[#5B3A62] text-white text-xs font-bold flex items-center justify-center shrink-0">1</span>
                            <span>Open <strong>https://astrology.nimadtech.in</strong> in <strong>Google Chrome</strong> on your Android phone.</span>
                        </li>
                        <li class="flex items-start gap-3 rounded-xl border border-ivory-deep/80 p-3 bg-white">
                            <span class="h-6 w-6 rounded-full bg-[#5B3A62] text-white text-xs font-bold flex items-center justify-center shrink-0">2</span>
                            <span>Tap the <strong>Three Dots (&#8942;)</strong> menu icon in the top-right corner and select <strong>"Add to Home screen"</strong> or <strong>"Install app"</strong>.</span>
                        </li>
                        <li class="flex items-start gap-3 rounded-xl border border-ivory-deep/80 p-3 bg-white">
                            <span class="h-6 w-6 rounded-full bg-[#5B3A62] text-white text-xs font-bold flex items-center justify-center shrink-0">3</span>
                            <span>Tap <strong>"Install"</strong>. The Crystal ऊर्जा app icon will appear on your home screen and open full-screen!</span>
                        </li>
                    </ol>
                </div>

                {{-- iOS Instructions --}}
                <div x-show="platformTab === 'ios'" x-cloak class="mt-5 space-y-4">
                    <div class="rounded-xl bg-cream-band border border-ivory-deep p-3.5 text-xs text-ink-muted">
                        <strong class="text-celestial">Important:</strong> On iPhone &amp; iPad, open this website using Apple <strong>Safari</strong> browser to add the app to your Home Screen.
                    </div>

                    <ol class="space-y-3 text-xs sm:text-sm text-ink">
                        <li class="flex items-start gap-3 rounded-xl border border-ivory-deep/80 p-3 bg-white">
                            <span class="h-6 w-6 rounded-full bg-[#5B3A62] text-white text-xs font-bold flex items-center justify-center shrink-0">1</span>
                            <span>Open <strong>https://astrology.nimadtech.in</strong> in <strong>Safari</strong> on your iPhone or iPad.</span>
                        </li>
                        <li class="flex items-start gap-3 rounded-xl border border-ivory-deep/80 p-3 bg-white">
                            <span class="h-6 w-6 rounded-full bg-[#5B3A62] text-white text-xs font-bold flex items-center justify-center shrink-0">2</span>
                            <span>Tap the <strong>Share icon (&#9112; box with upward arrow)</strong> at the bottom of Safari, then scroll down and tap <strong>"Add to Home Screen"</strong>.</span>
                        </li>
                        <li class="flex items-start gap-3 rounded-xl border border-ivory-deep/80 p-3 bg-white">
                            <span class="h-6 w-6 rounded-full bg-[#5B3A62] text-white text-xs font-bold flex items-center justify-center shrink-0">3</span>
                            <span>Tap <strong>"Add"</strong> in the top-right corner. Crystal ऊर्जा will launch full-screen like a native iOS app!</span>
                        </li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
@endsection
