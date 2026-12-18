@props([
    'waHref' => '#',
])

<div
    x-show="open"
    x-cloak
    :class="minimized ? 'ai-chat-panel is-minimized' : 'ai-chat-panel'"
    role="dialog"
    aria-label="Crystal ऊर्जा Assistant"
>
    {{-- Branded Purple & Gold Header --}}
    <div style="background: linear-gradient(135deg, #4A2852 0%, #5B3A62 100%);" class="px-4 py-3 text-white flex items-center justify-between gap-2">
        <div class="flex items-center gap-2.5 min-w-0">
            <img
                src="{{ asset('images/logo-icon-96.png') }}?v=2"
                srcset="{{ asset('images/logo-icon-96.png') }}?v=2 96w, {{ asset('images/logo-icon.png') }}?v=2 256w"
                sizes="36px"
                width="36"
                height="36"
                alt="Crystal ऊर्जा"
                class="h-9 w-9 rounded-full border border-[#C8A46B]/80 object-cover shrink-0 bg-[#121318]"
            >
            <div class="min-w-0">
                <p class="font-serif text-lg font-semibold leading-none truncate">Crystal ऊर्जा Assistant</p>
                <p class="text-[10px] tracking-wide text-[#E5C98B] mt-0.5 truncate">Your Personal Spiritual Shopping Assistant</p>
            </div>
        </div>

        <div class="flex items-center gap-1 shrink-0">
            <button
                type="button"
                @click="clearChat()"
                class="da-chat-header-btn"
                title="Clear Conversation"
            >
                Clear
            </button>
            <button
                type="button"
                @click="toggleMinimize()"
                class="p-1.5 rounded-full hover:bg-white/10 text-white transition"
                :aria-label="minimized ? 'Expand Chat' : 'Minimize Chat'"
                :title="minimized ? 'Expand' : 'Minimize'"
            >
                <i x-show="!minimized" data-lucide="minus" class="w-4 h-4"></i>
                <i x-show="minimized" data-lucide="maximize-2" class="w-3.5 h-3.5"></i>
            </button>
            <button
                type="button"
                @click="close()"
                class="p-1.5 rounded-full hover:bg-white/10 text-white transition"
                aria-label="Close Crystal ऊर्जा Assistant"
                title="Close"
            >
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
    </div>

    {{-- Collapsible Body & Footer --}}
    <div x-show="!minimized" class="flex flex-col min-h-0 flex-1">
        {{-- Scrollable Conversation History --}}
        <div x-ref="chatScroll" class="da-chat-body text-xs">
            <template x-if="booting && messages.length === 0">
                <div class="da-chat-msg-bot text-ink-muted flex items-center gap-2">
                    <div class="da-typing-dots"><span></span><span></span><span></span></div>
                    <span>Connecting to Crystal ऊर्जा Assistant...</span>
                </div>
            </template>

            <template x-for="msg in messages" :key="msg.id">
                <div :class="msg.sender === 'user' ? 'flex justify-end' : 'flex justify-start'">
                    <div :class="msg.sender === 'user' ? 'da-chat-msg-user' : 'da-chat-msg-bot'">
                        <p class="leading-relaxed whitespace-pre-line" x-text="msg.text"></p>

                        {{-- Product Recommendation Cards --}}
                        <template x-if="msg.cards && msg.cards.length > 0">
                            <div class="mt-3 space-y-2">
                                <template x-for="card in msg.cards" :key="card.id">
                                    <div class="da-chat-product-card">
                                        <img :src="card.image" :alt="card.name" width="56" height="56" class="da-chat-product-thumb">
                                        <div class="min-w-0 flex-1">
                                            <p class="text-xs font-semibold text-celestial truncate" x-text="card.name"></p>
                                            <div class="mt-0.5 flex items-center gap-2 text-[11px]">
                                                <span class="font-bold text-[#86692E]" x-text="formatCurrency(card.price)"></span>
                                                <span
                                                    :class="card.in_stock ? 'text-emerald-700 bg-emerald-50 border-emerald-200' : 'text-red-600 bg-red-50 border-red-200'"
                                                    class="rounded-full border px-1.5 py-0.5 text-[9px] font-semibold"
                                                    x-text="card.in_stock ? 'In Stock' : 'Out of Stock'"
                                                ></span>
                                            </div>
                                            <div class="mt-1.5 flex items-center gap-1.5">
                                                <a :href="card.url" class="text-[10px] font-semibold text-[#5B3A62] hover:underline">View</a>
                                                <template x-if="card.in_stock">
                                                    <button
                                                        type="button"
                                                        @click="addCardToBag(card)"
                                                        :disabled="sending"
                                                        class="rounded-full bg-[#5B3A62] hover:bg-[#4A2852] text-white px-2.5 py-0.5 text-[10px] font-semibold transition cursor-pointer"
                                                    >
                                                        Add to Bag
                                                    </button>
                                                </template>
                                            </div>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </template>

                        {{-- Verified Order Status Card --}}
                        <template x-if="msg.order">
                            <div class="da-chat-order-card text-[11px] space-y-1">
                                <div class="flex items-center justify-between font-semibold text-celestial">
                                    <span x-text="msg.order.order_number"></span>
                                    <span x-text="formatCurrency(msg.order.grand_total)"></span>
                                </div>
                                <div class="flex flex-wrap gap-1.5 pt-0.5">
                                    <span class="rounded-full bg-[#5B3A62] text-white px-2 py-0.5 text-[10px] font-semibold" x-text="'Order: ' + msg.order.status"></span>
                                    <span class="rounded-full bg-[#EFE8F5] text-[#5B3A62] px-2 py-0.5 text-[10px] font-semibold" x-text="'Payment: ' + msg.order.payment_status"></span>
                                </div>
                                <template x-if="msg.order.tracking_number">
                                    <p class="text-ink-muted pt-0.5" x-text="(msg.order.courier_name || 'Courier') + ' • ' + msg.order.tracking_number"></p>
                                </template>
                            </div>
                        </template>

                        {{-- Embedded Consultation Slot Booking Widget (40 Min ₹1,100 & 10 Min Crystal ₹250) --}}
                        <template x-if="msg.showBookingWidget">
                            <div class="mt-3 pt-3 border-t border-[#EFE8F5]">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="font-serif text-sm font-semibold text-[#4A2852]">Book Consultation</span>
                                    <span class="text-[10px] font-semibold text-[#A68249]" x-text="(form.consultation_plan === 'crystal_10' ? '10 Min' : '40 Min') + ' • ₹' + (form.consultation_plan === 'crystal_10' ? '250' : '1,100')"></span>
                                </div>

                                {{-- Step 1: Plan, Date & Time Slot --}}
                                <div x-show="bookingCardStep === 'schedule'" class="space-y-3">
                                    <div class="flex items-center justify-between">
                                        <p class="text-[11px] font-semibold uppercase tracking-wider text-[#A68249]">Step 1 of 2 &bull; Date &amp; Slot</p>
                                        <span class="text-[11px] font-semibold text-[#5B3A62]" x-text="(form.consultation_plan === 'crystal_10' ? '10 Min' : '40 Min') + ' • ₹' + (form.consultation_plan === 'crystal_10' ? '250' : '1,100')"></span>
                                    </div>

                                    <div class="grid grid-cols-2 gap-1.5">
                                        <button
                                            type="button"
                                            @click="selectPlan('personal_40')"
                                            :class="form.consultation_plan === 'personal_40' ? 'ai-slot-pill is-selected' : 'ai-slot-pill'"
                                            class="text-left"
                                        >
                                            <span class="block text-[11px] font-semibold">40 Min Astrology</span>
                                            <span class="text-[10px] opacity-85">₹1,100</span>
                                        </button>
                                        <button
                                            type="button"
                                            @click="selectPlan('crystal_10')"
                                            :class="form.consultation_plan === 'crystal_10' ? 'ai-slot-pill is-selected' : 'ai-slot-pill'"
                                            class="text-left"
                                        >
                                            <span class="block text-[11px] font-semibold">10 Min Crystal</span>
                                            <span class="text-[10px] opacity-85">₹250</span>
                                        </button>
                                    </div>

                                    <div>
                                        <label class="block text-[11px] font-semibold text-ink-muted mb-1">Preferred Date *</label>
                                        <input type="date" x-model="form.preferred_date" @change="fetchDateSlots()" min="{{ now()->format('Y-m-d') }}" class="input-luxury !py-2 !text-xs w-full">
                                    </div>

                                    <div>
                                        <div class="flex items-center justify-between mb-1.5">
                                            <label class="block text-[11px] font-semibold text-ink-muted" x-text="'Available Slots (' + (form.consultation_plan === 'crystal_10' ? '10 Min • ₹250' : '40 Min • ₹1,100') + ')'"></label>
                                            <span x-show="loadingDateSlots" class="text-[10px] text-[#A68249]">Loading...</span>
                                        </div>

                                        <template x-if="dateSlots.length > 0">
                                            <div class="grid grid-cols-2 gap-1.5">
                                                <template x-for="slot in dateSlots" :key="slot.id">
                                                    <button
                                                        type="button"
                                                        :disabled="slot.is_booked"
                                                        @click="selectDateSlot(slot)"
                                                        :class="slot.is_booked
                                                            ? 'ai-slot-pill !bg-red-50 !text-red-400 !border-red-200 cursor-not-allowed opacity-75'
                                                            : (form.slot_id === slot.id ? 'ai-slot-pill is-selected' : 'ai-slot-pill')"
                                                        class="flex items-center justify-between gap-1 text-left"
                                                    >
                                                        <span x-text="slot.start_time"></span>
                                                        <span class="text-[10px]" x-text="slot.is_booked ? 'Booked' : ('₹' + Number(form.consultation_plan === 'crystal_10' ? 250 : slot.price).toLocaleString('en-IN'))"></span>
                                                    </button>
                                                </template>
                                            </div>
                                        </template>

                                        <template x-if="!loadingDateSlots && dateSlots.length === 0">
                                            <div class="grid grid-cols-2 gap-1.5">
                                                <template x-for="slot in timeSlots" :key="slot">
                                                    <button
                                                        type="button"
                                                        @click="form.slot_id = null; form.preferred_time = slot"
                                                        :class="form.preferred_time === slot ? 'ai-slot-pill is-selected' : 'ai-slot-pill'"
                                                        x-text="slot"
                                                    ></button>
                                                </template>
                                            </div>
                                        </template>
                                    </div>

                                    <template x-if="bookingError">
                                        <p class="text-[11px] text-red-600 font-medium" x-text="bookingError"></p>
                                    </template>

                                    <button type="button" @click="goToDetailsStep()" class="btn-primary w-full justify-center !py-2 text-xs">
                                        Next: Your Details &rarr;
                                    </button>
                                </div>

                                {{-- Step 2: Contact Details & Confirm --}}
                                <div x-show="bookingCardStep === 'details'" class="space-y-2.5">
                                    <div class="flex items-center justify-between">
                                        <p class="text-[11px] font-semibold uppercase tracking-wider text-[#A68249]">Step 2 of 2 &bull; Contact Info</p>
                                        <button type="button" @click="bookingCardStep = 'schedule'" class="text-[11px] text-[#5B3A62] underline">&larr; Change Date/Slot</button>
                                    </div>

                                    <div class="rounded-lg bg-lavender-band/70 px-3 py-2 text-[11px] text-[#5B3A62] font-medium">
                                        <span x-text="form.preferred_date"></span> &bull; <span x-text="form.preferred_time"></span> &bull; ₹<span x-text="form.consultation_plan === 'crystal_10' ? '250' : '1,100'"></span>
                                    </div>

                                    <input type="text" x-model="form.name" placeholder="Full Name *" class="input-luxury !py-1.5 !text-xs w-full">
                                    <input type="text" x-model="form.phone" placeholder="Mobile / WhatsApp Number *" class="input-luxury !py-1.5 !text-xs w-full">
                                    <input type="email" x-model="form.email" placeholder="Email Address *" class="input-luxury !py-1.5 !text-xs w-full">
                                    <input type="text" x-model="form.payment_reference" placeholder="UPI / Transaction Ref (Optional)" class="input-luxury !py-1.5 !text-xs w-full">
                                    <textarea x-model="form.message" rows="2" placeholder="Birth details or question..." class="input-luxury !py-1.5 !text-xs w-full"></textarea>

                                    <template x-if="bookingError">
                                        <p class="text-[11px] text-red-600 font-medium" x-text="bookingError"></p>
                                    </template>

                                    <button
                                        type="button"
                                        @click="submitBookingForm()"
                                        :disabled="bookingSubmitting"
                                        class="btn-primary w-full justify-center !py-2 text-xs"
                                    >
                                        <span x-text="bookingSubmitting ? 'Booking Slot...' : ('Confirm & Book Consultation (₹' + (form.consultation_plan === 'crystal_10' ? '250' : '1,100') + ') ✓')"></span>
                                    </button>
                                </div>

                                {{-- Step 3: Confirmed Summary --}}
                                <div x-show="bookingCardStep === 'done' && lastBooking" class="space-y-2.5 rounded-xl bg-emerald-100/70 border border-emerald-200 p-3 text-xs">
                                    <p class="font-semibold text-emerald-800 text-sm">Consultation Slot Confirmed!</p>
                                    <p class="text-ink">Thank you, <strong x-text="lastBooking?.name"></strong>. Confirmation emails have been sent.</p>
                                    <div class="rounded-lg bg-white p-2 text-[11px] space-y-1 text-ink-muted border border-emerald-200">
                                        <div><strong>Date:</strong> <span x-text="lastBooking?.preferred_date"></span></div>
                                        <div><strong>Slot:</strong> <span x-text="lastBooking?.preferred_time"></span></div>
                                        <div><strong>Fee:</strong> ₹<span x-text="Number(lastBooking?.price || 1100).toLocaleString('en-IN')"></span></div>
                                    </div>
                                    <div class="flex flex-wrap gap-2">
                                        <a href="{{ $waHref }}" target="_blank" rel="noopener" class="btn-primary !py-1.5 !px-3 text-[11px]">Chat on WhatsApp</a>
                                        <button type="button" @click="bookingCardStep = 'schedule'; fetchDateSlots()" class="btn-secondary !py-1.5 !px-3 text-[11px]">Book Another</button>
                                    </div>
                                </div>
                            </div>
                        </template>

                        {{-- Quick Reply Chips --}}
                        <template x-if="msg.quickReplies && msg.quickReplies.length > 0">
                            <div class="mt-3 flex flex-wrap gap-1.5">
                                <template x-for="(btn, idx) in msg.quickReplies" :key="idx">
                                    <button
                                        type="button"
                                        @click="handleQuickReply(btn)"
                                        :disabled="sending"
                                        :class="btn.primary ? 'da-quick-chip is-primary' : 'da-quick-chip'"
                                        x-text="btn.label"
                                    ></button>
                                </template>
                            </div>
                        </template>
                    </div>
                </div>
            </template>

            {{-- Typing Indicator --}}
            <template x-if="sending">
                <div class="flex justify-start">
                    <div class="da-chat-msg-bot !w-auto !px-3.5 !py-2">
                        <div class="da-typing-dots" aria-label="Assistant typing">
                            <span></span><span></span><span></span>
                        </div>
                    </div>
                </div>
            </template>
        </div>

        {{-- Error / Retry Banner --}}
        <template x-if="errorBanner">
            <div class="da-chat-error-bar">
                <span x-text="errorBanner" class="truncate"></span>
                <button type="button" @click="retryLast()" class="font-semibold underline shrink-0 cursor-pointer">Retry</button>
            </div>
        </template>

        {{-- Free-Text Input --}}
        <form @submit.prevent="sendMessage()" class="p-3 bg-white border-t border-[#E6DCEB] flex items-center gap-2">
            <input
                x-ref="chatInput"
                type="text"
                x-model="inputText"
                maxlength="500"
                :disabled="sending || booting"
                placeholder="Ask about crystals, gift under ₹2000, order..."
                class="input-luxury !py-2 !text-xs flex-1"
            >
            <button
                type="submit"
                :disabled="sending || booting || !inputText.trim()"
                class="btn-primary !py-2 !px-3.5 text-xs shrink-0 disabled:opacity-50"
            >
                Send
            </button>
        </form>
    </div>
</div>
