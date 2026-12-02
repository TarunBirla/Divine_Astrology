function divineAssistant(config) {
    return {
        open: false,
        inputText: '',
        bookingStep: null,
        dateInput: config.minDate || '',
        submitting: false,
        practices: config.practices || [
            'Numerology Reading',
            'Tarot Guidance',
            'Candle Healing',
            'Pendulum Reading',
            'Crystal Consultation',
        ],
        timeSlots: ['Flexible', 'Morning', 'Afternoon', 'Evening'],
        form: {
            practice: '',
            preferred_date: config.minDate || '',
            preferred_time: 'Flexible',
            name: config.userName || '',
            email: config.userEmail || '',
            phone: config.userPhone || '',
            message: '',
        },
        messages: [
            {
                id: 1,
                sender: 'bot',
                text: 'Namaste! Welcome to Divine Astrology by Ankita Garg. I can help you book a consultation right here in chat, or answer questions about crystals, certificates & orders.',
                chips: [
                    { label: 'Book a Consultation', action: 'start_booking' },
                    { label: 'Explore Crystals', url: config.urls.crystals },
                    { label: 'Official Certificates', url: config.urls.certificates },
                    { label: 'WhatsApp Us', url: config.urls.whatsapp, external: true },
                ],
            },
        ],
        nextMsgId: 2,

        toggle() {
            this.open = !this.open;
            if (this.open) {
                this.scrollToBottom();
            }
        },

        pushBot(text, extra) {
            this.messages.push(Object.assign({
                id: this.nextMsgId++,
                sender: 'bot',
                text: text,
            }, extra || {}));
            this.scrollToBottom();
        },

        pushUser(text) {
            this.messages.push({
                id: this.nextMsgId++,
                sender: 'user',
                text: text,
            });
            this.scrollToBottom();
        },

        scrollToBottom() {
            this.$nextTick(() => {
                const box = this.$refs.chatScroll;
                if (box) {
                    box.scrollTop = box.scrollHeight;
                }
            });
        },

        handleChip(chip) {
            if (chip.url) {
                if (chip.external) {
                    window.open(chip.url, '_blank', 'noopener');
                } else {
                    window.location.href = chip.url;
                }
                return;
            }
            if (chip.action === 'start_booking') {
                this.startBookingFlow();
            } else if (chip.action === 'skip_notes') {
                this.form.message = '';
                this.pushUser('Skip notes & submit booking');
                this.submitBooking();
            }
        },

        startBookingFlow() {
            this.bookingStep = 'practice';
            this.form.practice = '';
            this.pushUser('I want to book a consultation');
            this.pushBot('Let us book your personal consultation right here! First, choose a practice:', {
                practiceOptions: this.practices,
            });
        },

        selectPractice(practice) {
            if (this.bookingStep !== 'practice') return;
            this.form.practice = practice;
            this.bookingStep = 'date';
            this.pushUser(practice);
            this.pushBot('Great choice. Select your preferred consultation date below:', {
                showDatePicker: true,
            });
        },

        confirmDate() {
            const val = (this.dateInput || '').trim();
            if (!val) {
                this.pushBot('Please select a valid date (today or upcoming).');
                return;
            }
            this.form.preferred_date = val;
            this.bookingStep = 'time';
            this.pushUser(val);
            this.pushBot('Preferred time slot (IST)? Choose one below:', {
                timeOptions: this.timeSlots,
            });
        },

        selectTime(slot) {
            if (this.bookingStep !== 'time') return;
            this.form.preferred_time = slot;
            this.bookingStep = 'name';
            this.pushUser(slot);
            if (this.form.name) {
                this.pushBot('Your Full Name? (Type below or press Enter to confirm "' + this.form.name + '")');
                this.inputText = this.form.name;
            } else {
                this.pushBot('May I have your Full Name?');
            }
        },

        sendUserMessage() {
            const text = (this.inputText || '').trim();
            if (!text || this.submitting) return;
            this.inputText = '';

            if (this.bookingStep === 'name') {
                if (text.length < 2) {
                    this.pushBot('Please enter your full name (at least 2 characters).');
                    return;
                }
                this.form.name = text;
                this.bookingStep = 'email';
                this.pushUser(text);
                if (this.form.email) {
                    this.pushBot('What is your Email address for confirmation? (Or confirm below)');
                    this.inputText = this.form.email;
                } else {
                    this.pushBot('Please enter your Email Address:');
                }
                return;
            }

            if (this.bookingStep === 'email') {
                if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(text)) {
                    this.pushBot('Please enter a valid email address (for example: name@example.com).');
                    return;
                }
                this.form.email = text;
                this.bookingStep = 'phone';
                this.pushUser(text);
                if (this.form.phone) {
                    this.pushBot('Please share your Mobile / WhatsApp number:');
                    this.inputText = this.form.phone;
                } else {
                    this.pushBot('Please enter your 10-digit Mobile / WhatsApp number:');
                }
                return;
            }

            if (this.bookingStep === 'phone') {
                if (text.length < 7) {
                    this.pushBot('Please enter a valid phone number (at least 7 digits).');
                    return;
                }
                this.form.phone = text;
                this.bookingStep = 'notes';
                this.pushUser(text);
                this.pushBot('Finally, type any specific questions or intentions (or click Skip & Submit):', {
                    chips: [{ label: 'Skip Notes & Submit Booking', action: 'skip_notes' }],
                });
                return;
            }

            if (this.bookingStep === 'notes') {
                this.form.message = text;
                this.pushUser(text);
                this.submitBooking();
                return;
            }

            this.pushUser(text);
            this.answerGeneralQuery(text);
        },

        answerGeneralQuery(text) {
            const q = text.toLowerCase();
            if (q.includes('book') || q.includes('consult') || q.includes('appoint') || q.includes('tarot') || q.includes('numerology') || q.includes('healing')) {
                this.bookingStep = 'practice';
                this.pushBot('I can book your appointment right here! Select a practice to begin:', {
                    practiceOptions: this.practices,
                });
                return;
            }
            if (q.includes('whatsapp') || q.includes('phone') || q.includes('call') || q.includes('contact')) {
                this.pushBot('You can message us directly on WhatsApp at ' + config.whatsappDisplay + '.', {
                    chips: [
                        { label: 'Open WhatsApp Chat', url: config.urls.whatsapp, external: true },
                        { label: 'Contact & App Page', url: config.urls.contact },
                    ],
                });
                return;
            }
            if (q.includes('certif') || q.includes('diploma') || q.includes('ankita')) {
                this.pushBot('Ankita Garg holds official diplomas in Lal Kitab Astrology and Crystal Healing from Academy Of Vedic Vidya.', {
                    chips: [{ label: 'View Certificates', url: config.urls.certificates }],
                });
                return;
            }
            if (q.includes('gallery') || q.includes('photo') || q.includes('img') || q.includes('image')) {
                this.pushBot('Explore our Sanctuary Gallery showcasing our crystals, healing space, and reference chart.', {
                    chips: [{ label: 'Open Gallery', url: config.urls.gallery }],
                });
                return;
            }
            if (q.includes('order') || q.includes('track')) {
                this.pushBot('You can track any order with your Order Number or log into My Account.', {
                    chips: [{ label: 'Track Order', url: config.urls.track }],
                });
                return;
            }

            this.pushBot('Thank you for reaching out! Choose an option below to continue:', {
                chips: [
                    { label: 'Book a Consultation', action: 'start_booking' },
                    { label: 'Shop Sanctuary', url: config.urls.shop },
                    { label: 'WhatsApp ' + config.whatsappDisplay, url: config.urls.whatsapp, external: true },
                ],
            });
        },

        async submitBooking() {
            this.submitting = true;
            try {
                const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                const res = await fetch(config.urls.bookEndpoint, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': token,
                    },
                    body: JSON.stringify(this.form),
                });
                const data = await res.json();
                if (!res.ok) {
                    const firstErr = data?.errors ? Object.values(data.errors)[0]?.[0] : (data?.message || 'Unable to submit booking.');
                    this.pushBot('Oops: ' + firstErr);
                    return;
                }
                this.bookingStep = null;
                this.pushBot(
                    'Booking Confirmed for ' + data.booking.name + '! Practice: ' + data.booking.practice + ' • Date: ' + (data.booking.preferred_date || this.form.preferred_date) + ' (' + data.booking.preferred_time + '). Our team will connect shortly.',
                    {
                        chips: [
                            { label: 'Open Full /book Page', url: config.urls.bookPage },
                            { label: 'Chat on WhatsApp', url: config.urls.whatsapp, external: true },
                        ],
                    }
                );
            } catch (e) {
                this.pushBot('Network error while saving your booking. Please try again or use WhatsApp.');
            } finally {
                this.submitting = false;
            }
        },
    };
}
