function divineChatbot(config) {
    const STORAGE_KEY = 'da_chatbot_conversation_token';

    return {
        open: false,
        minimized: false,
        booting: false,
        sending: false,
        bookingSubmitting: false,
        errorBanner: '',
        lastFailedPayload: null,
        conversationToken: '',
        inputText: '',
        messages: [],
        nextLocalId: 1,

        // Embedded Consultation Booking Widget state (preserves /ai-assistant/book flow)
        bookingCardStep: 'schedule', // 'schedule' | 'details' | 'done'
        bookingError: '',
        lastBooking: null,
        dateSlots: [],
        loadingDateSlots: false,
        timeSlots: ['Flexible', 'Morning', 'Afternoon', 'Evening'],
        form: {
            consultation_plan: 'personal_40',
            practice: 'Personal Consultation',
            preferred_date: config.minDate || '',
            preferred_time: 'Flexible',
            slot_id: null,
            payment_reference: '',
            name: config.userName || '',
            email: config.userEmail || '',
            phone: config.userPhone || '',
            message: '',
        },

        init() {
            try {
                const saved = window.localStorage.getItem(STORAGE_KEY);
                if (saved) {
                    this.conversationToken = saved;
                }
            } catch (e) {
                // Ignore storage restrictions
            }
        },

        csrfToken() {
            return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        },

        async toggle() {
            this.open = !this.open;
            this.minimized = false;

            if (this.open) {
                if (this.messages.length === 0) {
                    await this.startOrResumeChat();
                }
                this.scrollToBottom();
                this.$nextTick(() => {
                    this.$refs.chatInput?.focus();
                    window.refreshLucideIcons?.();
                });
            }
        },

        toggleMinimize() {
            this.minimized = !this.minimized;
            if (!this.minimized) {
                this.scrollToBottom();
            }
        },

        close() {
            this.open = false;
        },

        saveToken(token) {
            this.conversationToken = token || '';
            try {
                if (this.conversationToken) {
                    window.localStorage.setItem(STORAGE_KEY, this.conversationToken);
                } else {
                    window.localStorage.removeItem(STORAGE_KEY);
                }
            } catch (e) {
                // Ignore storage restrictions
            }
        },

        async postJson(url, payload) {
            const res = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': this.csrfToken(),
                },
                body: JSON.stringify(payload || {}),
            });
            const data = await res.json().catch(() => ({}));
            return { ok: res.ok, status: res.status, data };
        },

        async startOrResumeChat() {
            this.booting = true;
            this.errorBanner = '';
            try {
                const payload = this.conversationToken
                    ? { conversation_token: this.conversationToken, channel: 'web_widget' }
                    : { channel: 'web_widget' };

                const { ok, data } = await this.postJson(config.urls.start, payload);
                if (!ok || !data.conversation_token) {
                    this.errorBanner = data.message || 'Unable to connect to Crystal ऊर्जा Assistant.';
                    return;
                }

                this.saveToken(data.conversation_token);
                this.hydrateFromStart(data);
            } catch (e) {
                this.errorBanner = 'Network error starting chat. Tap Retry to reconnect.';
                this.lastFailedPayload = { type: 'start' };
            } finally {
                this.booting = false;
                this.scrollToBottom();
            }
        },

        hydrateFromStart(data) {
            const history = Array.isArray(data.messages) ? data.messages : [];
            if (history.length > 0) {
                this.messages = history.map((m) => this.normalizeHistoryMessage(m));
            } else {
                this.messages = [
                    {
                        id: this.nextLocalId++,
                        sender: 'bot',
                        messageType: 'text',
                        text: data.welcome_message || 'Namaste! Welcome to Crystal ऊर्जा.',
                        cards: [],
                        slots: [],
                        order: null,
                        quickReplies: data.quick_actions || [],
                        showBookingWidget: false,
                    },
                ];
            }
        },

        normalizeHistoryMessage(m) {
            const p = m.payload || {};
            return {
                id: m.id || this.nextLocalId++,
                sender: m.sender || 'bot',
                messageType: m.message_type || 'text',
                text: m.text || '',
                cards: Array.isArray(p.cards) ? p.cards : [],
                slots: Array.isArray(p.slots) ? p.slots : [],
                order: p.order || null,
                quickReplies: Array.isArray(p.quick_replies) ? p.quick_replies : [],
                showBookingWidget: false,
            };
        },

        pushLocalMessage(msg) {
            this.messages.push(
                Object.assign(
                    {
                        id: this.nextLocalId++,
                        sender: 'bot',
                        messageType: 'text',
                        text: '',
                        cards: [],
                        slots: [],
                        order: null,
                        quickReplies: [],
                        showBookingWidget: false,
                    },
                    msg || {}
                )
            );
            this.scrollToBottom();
            this.$nextTick(() => window.refreshLucideIcons?.());
        },

        async sendMessage() {
            const text = (this.inputText || '').trim();
            if (!text || this.sending || this.booting) return;

            this.errorBanner = '';
            this.lastFailedPayload = null;
            this.inputText = '';

            if (!this.conversationToken) {
                await this.startOrResumeChat();
                if (!this.conversationToken) {
                    this.inputText = text;
                    return;
                }
            }

            this.pushLocalMessage({ sender: 'user', text });
            this.sending = true;
            this.scrollToBottom();

            try {
                let { ok, status, data } = await this.postJson(config.urls.message, {
                    conversation_token: this.conversationToken,
                    message: text,
                });

                // Recover transparently if conversation expired or session rotated
                if (status === 403) {
                    this.saveToken('');
                    await this.startOrResumeChat();
                    if (this.conversationToken) {
                        const retry = await this.postJson(config.urls.message, {
                            conversation_token: this.conversationToken,
                            message: text,
                        });
                        ok = retry.ok;
                        status = retry.status;
                        data = retry.data;
                    }
                }

                if (!ok) {
                    const errText = data?.errors
                        ? Object.values(data.errors)[0]?.[0]
                        : data?.message || 'Unable to process message.';
                    this.errorBanner = errText;
                    this.lastFailedPayload = { type: 'message', text };
                    return;
                }

                this.applyBotReply(data);
            } catch (e) {
                this.errorBanner = 'Connection interrupted. Please tap Retry.';
                this.lastFailedPayload = { type: 'message', text };
            } finally {
                this.sending = false;
                this.scrollToBottom();
            }
        },

        async handleQuickReply(btn) {
            if (!btn || this.sending || this.booting) return;

            if (btn.url) {
                if (btn.external) {
                    window.open(btn.url, '_blank', 'noopener');
                } else {
                    window.location.href = btn.url;
                }
                return;
            }

            if (btn.action === 'quick_action' && btn.params?.key === 'book_consultation') {
                this.openBookingWidget(btn.label || 'Book Consultation');
                return;
            }

            await this.dispatchAction(btn.action, Object.assign({ label: btn.label }, btn.params || {}));
        },

        async addCardToBag(card) {
            if (!card || this.sending || !card.in_stock) return;
            await this.dispatchAction('add_to_cart', {
                label: 'Add ' + card.name + ' to Bag',
                product_id: card.id,
                product_variant_id: card.default_variant_id || null,
                quantity: 1,
            });
        },

        async dispatchAction(action, params) {
            if (!action) return;
            this.errorBanner = '';

            if (!this.conversationToken) {
                await this.startOrResumeChat();
                if (!this.conversationToken) return;
            }

            const label = params?.label || action;
            this.pushLocalMessage({ sender: 'user', text: label });
            this.sending = true;
            this.scrollToBottom();

            try {
                const { ok, data } = await this.postJson(config.urls.action, {
                    conversation_token: this.conversationToken,
                    action,
                    params: params || {},
                });

                if (!ok) {
                    this.errorBanner = data?.message || 'Action could not be completed.';
                    return;
                }

                this.applyBotReply(data);
            } catch (e) {
                this.errorBanner = 'Network error performing action. Tap Retry.';
                this.lastFailedPayload = { type: 'action', action, params };
            } finally {
                this.sending = false;
                this.scrollToBottom();
            }
        },

        applyBotReply(data) {
            if (data.cart_updated && window.Alpine?.store('cartDrawer')) {
                window.Alpine.store('cartDrawer').refresh();
            }

            const showWidget = data.intent === 'consultation_booking' && Array.isArray(data.slots) && data.slots.length > 0;
            if (showWidget) {
                this.dateSlots = data.slots;
                if (data.slots[0]?.slot_date) {
                    this.form.preferred_date = data.slots[0].slot_date;
                }
                this.bookingCardStep = 'schedule';
            }

            this.pushLocalMessage({
                id: data.message_id || this.nextLocalId++,
                sender: 'bot',
                messageType: data.message_type || 'text',
                text: data.text || '',
                cards: Array.isArray(data.cards) ? data.cards : [],
                slots: Array.isArray(data.slots) ? data.slots : [],
                order: data.order || null,
                quickReplies: Array.isArray(data.quick_replies) ? data.quick_replies : [],
                showBookingWidget: showWidget,
            });
        },

        async clearChat() {
            if (this.sending || this.booting) return;
            this.errorBanner = '';
            this.lastFailedPayload = null;

            if (this.conversationToken) {
                try {
                    const { ok, data } = await this.postJson(config.urls.clear, {
                        conversation_token: this.conversationToken,
                    });
                    if (ok) {
                        this.messages = [
                            {
                                id: this.nextLocalId++,
                                sender: 'bot',
                                messageType: 'text',
                                text: 'Chat cleared! How can Crystal ऊर्जा Assistant help you today?',
                                cards: [],
                                slots: [],
                                order: null,
                                quickReplies: data.quick_actions || [],
                                showBookingWidget: false,
                            },
                        ];
                        this.scrollToBottom();
                        return;
                    }
                } catch (e) {
                    // Fall through to fresh start
                }
            }

            this.saveToken('');
            this.messages = [];
            await this.startOrResumeChat();
        },

        async retryLast() {
            const last = this.lastFailedPayload;
            this.errorBanner = '';
            this.lastFailedPayload = null;
            if (!last || last.type === 'start') {
                await this.startOrResumeChat();
            } else if (last.type === 'message') {
                this.inputText = last.text;
                await this.sendMessage();
            } else if (last.type === 'action') {
                await this.dispatchAction(last.action, last.params);
            }
        },

        // Embedded 2-step Consultation Booking Slot Picker (preserves existing /ai-assistant/book endpoint)
        openBookingWidget(userLabel) {
            this.bookingError = '';
            this.bookingCardStep = 'schedule';
            if (!this.form.preferred_date) {
                this.form.preferred_date = config.minDate || '';
            }
            if (userLabel) {
                this.pushLocalMessage({ sender: 'user', text: userLabel });
            }
            this.pushLocalMessage({
                sender: 'bot',
                text: 'Choose your session plan (40-min Astrology ₹1,100 or 10-min Crystal Consultation ₹250), date, and available slot below:',
                showBookingWidget: true,
            });
            this.fetchDateSlots();
        },

        selectPlan(plan) {
            this.form.consultation_plan = plan === 'crystal_10' ? 'crystal_10' : 'personal_40';
            this.form.practice = this.form.consultation_plan === 'crystal_10'
                ? 'Crystal Consultation'
                : 'Personal Consultation';
            if (this.form.slot_id && this.dateSlots.length > 0) {
                const slot = this.dateSlots.find((s) => s.id === this.form.slot_id);
                if (slot) this.selectDateSlot(slot);
            }
        },

        async fetchDateSlots() {
            if (!this.form.preferred_date || !config.urls.slotsEndpoint) {
                this.dateSlots = [];
                return;
            }
            this.loadingDateSlots = true;
            this.form.slot_id = null;
            try {
                const res = await fetch(config.urls.slotsEndpoint + '?date=' + encodeURIComponent(this.form.preferred_date));
                const data = await res.json();
                this.dateSlots = Array.isArray(data.slots) ? data.slots : [];
                const firstOpen = this.dateSlots.find((s) => !s.is_booked);
                if (firstOpen) {
                    this.selectDateSlot(firstOpen);
                }
            } catch (e) {
                this.dateSlots = [];
            } finally {
                this.loadingDateSlots = false;
            }
        },

        selectDateSlot(slot) {
            if (!slot || slot.is_booked) return;
            this.form.slot_id = slot.id;
            const mins = this.form.consultation_plan === 'crystal_10' ? 10 : (slot.duration_minutes || 40);
            this.form.preferred_time = (this.form.consultation_plan === 'crystal_10' ? slot.start_time : slot.time_range) + ' (' + mins + ' min)';
            this.bookingError = '';
        },

        goToDetailsStep() {
            this.bookingError = '';
            if (!this.form.preferred_date) {
                this.bookingError = 'Please choose your preferred date.';
                return;
            }
            if (this.dateSlots.length > 0 && !this.form.slot_id) {
                this.bookingError = 'Please choose an available (unbooked) slot.';
                return;
            }
            this.bookingCardStep = 'details';
            this.scrollToBottom();
        },

        async submitBookingForm() {
            this.bookingError = '';
            if (!this.form.preferred_date) {
                this.bookingError = 'Please select your preferred date.';
                this.bookingCardStep = 'schedule';
                return;
            }
            if (!this.form.name || this.form.name.trim().length < 2) {
                this.bookingError = 'Please enter your Full Name.';
                return;
            }
            if (!this.form.phone || this.form.phone.trim().length < 7) {
                this.bookingError = 'Please enter a valid Phone / WhatsApp number.';
                return;
            }
            if (!this.form.email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(this.form.email.trim())) {
                this.bookingError = 'Please enter a valid Email address.';
                return;
            }

            this.bookingSubmitting = true;
            try {
                const { ok, data } = await this.postJson(config.urls.bookEndpoint, this.form);
                if (!ok) {
                    const firstErr = data?.errors
                        ? Object.values(data.errors)[0]?.[0]
                        : data?.message || 'Could not save booking. Please check details.';
                    this.bookingError = firstErr;
                    return;
                }

                this.lastBooking = data.booking;
                this.bookingCardStep = 'done';
                this.scrollToBottom();
            } catch (e) {
                this.bookingError = 'Network issue while submitting. Please try again or tap WhatsApp.';
            } finally {
                this.bookingSubmitting = false;
            }
        },

        formatCurrency(amount) {
            return '₹' + Number(amount || 0).toLocaleString('en-IN');
        },

        scrollToBottom() {
            this.$nextTick(() => {
                const box = this.$refs.chatScroll;
                if (box) {
                    box.scrollTop = box.scrollHeight;
                }
            });
        },
    };
}
