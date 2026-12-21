@php
    $hidePopupRoutes = request()->routeIs('booking.*')
        || request()->routeIs('checkout.*')
        || request()->routeIs('cart.*')
        || request()->routeIs('login')
        || request()->routeIs('register')
        || request()->routeIs('password.*')
        || request()->routeIs('account.*')
        || request()->routeIs('wishlist.*')
        || request()->routeIs('orders.*')
        || request()->routeIs('setup*')
        || request()->routeIs('admin.*');
@endphp

@unless ($hidePopupRoutes)
    <div
        id="da-consultation-popup"
        x-data="{
            open: false,
            init() {
                try {
                    if (window.sessionStorage.getItem('da_crystal_popup_seen') === '1') {
                        return;
                    }
                } catch (e) {}

                setTimeout(() => {
                    this.open = true;
                }, 650);
            },
            dismiss() {
                this.open = false;
                try {
                    window.sessionStorage.setItem('da_crystal_popup_seen', '1');
                } catch (e) {}
            },
            goToBooking() {
                try {
                    window.sessionStorage.setItem('da_crystal_popup_seen', '1');
                } catch (e) {}
                this.open = false;
            }
        }"
        x-show="open"
        x-cloak
        @keydown.escape.window="dismiss()"
        class="da-welcome-popup-backdrop"
        role="dialog"
        aria-modal="true"
        aria-label="Crystal Consultation Offer"
    >
        <div class="da-welcome-popup-overlay" @click="dismiss()"></div>

        <div
            class="da-welcome-popup-card"
            x-show="open"
            x-transition:enter="transition ease-out duration-250"
            x-transition:enter-start="opacity-0 scale-95 translate-y-2"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
        >
            <button
                type="button"
                @click="dismiss()"
                class="da-welcome-popup-close"
                aria-label="Close consultation offer"
            >
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </button>

            <a
                href="{{ route('booking.create', ['plan' => 'crystal_10']) }}"
                @click="goToBooking()"
                class="block w-full focus:outline-none"
                title="Book Your Crystal Consultation — ₹250"
            >
                <img
                    src="{{ asset('images/thumbs/crystal-consultation-popup-sm.jpg') }}"
                    srcset="{{ asset('images/thumbs/crystal-consultation-popup-sm.jpg') }} 440w, {{ asset('images/crystal-consultation-popup.jpg') }} 600w"
                    sizes="(max-width: 640px) 92vw, 440px"
                    width="440"
                    height="511"
                    loading="lazy"
                    alt="Crystal ऊर्जा — So Many Crystals... Which One is Yours? Book Crystal Consultation at ₹250"
                    class="da-welcome-popup-img"
                >
            </a>

            <div class="da-welcome-popup-footer">
                <a
                    href="{{ route('booking.create', ['plan' => 'crystal_10']) }}"
                    @click="goToBooking()"
                    class="da-welcome-popup-cta"
                >
                    <span>Book a Consultation</span>
                    <span aria-hidden="true">&rarr;</span>
                </a>
                <button
                    type="button"
                    @click="dismiss()"
                    class="da-welcome-popup-skip"
                >
                    Maybe later, continue browsing
                </button>
            </div>
        </div>
    </div>
@endunless
