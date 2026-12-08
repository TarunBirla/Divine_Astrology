function divineAssistant(config) {
    return {
        open: false,
        inputText: '',
        submitting: false,
        bookingError: '',
        bookingCardStep: null, // null | 'practice' | 'schedule' | 'details' | 'done'
        lastBooking: null,
        practiceList: [
            { key: 'Numerology Reading', desc: 'Discover patterns in your birth numbers & path.' },
            { key: 'Tarot Guidance', desc: 'Gain compassionate perspective on decisions.' },
            { key: 'Candle Healing', desc: 'Calm intention ritual for clarity & stillness.' },
            { key: 'Pendulum Reading', desc: 'Focused intuitive reflection on key questions.' },
            { key: 'Crystal Consultation', desc: 'Personalized crystal pairing for your goals.' },
        ],
        timeSlots: ['Flexible', 'Morning', 'Afternoon', 'Evening'],
        dateSlots: [],
        loadingDateSlots: false,
        crystalGoals: [
            {
                key: 'wealth',
                label: 'Wealth, Career & Growth',
                crystal: 'Pyrite & Citrine',
                chakraElement: 'Root / Solar Plexus • Earth & Fire Elements',
                advice: 'Pyrite and Citrine are traditionally loved for workspaces, confidence, and abundance intentions.',
                url: config.urls.shop + '?meaning=wealth-abundance',
            },
            {
                key: 'love',
                label: 'Love, Warmth & Relationships',
                crystal: 'Rose Quartz',
                chakraElement: 'Heart Chakra • Air Element',
                advice: 'Rose Quartz gently nurtures compassion, emotional balance, and harmonious relationships.',
                url: config.urls.shop + '?meaning=love-harmony',
            },
            {
                key: 'calm',
                label: 'Peace, Stress Relief & Sleep',
                crystal: 'Amethyst & Howlite',
                chakraElement: 'Third Eye / Crown • Space Element',
                advice: 'Amethyst is cherished for evening relaxation, calm stillness, and restful meditation corners.',
                url: config.urls.shop + '?meaning=calm-peace',
            },
            {
                key: 'protection',
                label: 'Aura Protection & Grounding',
                crystal: 'Black Tourmaline & Black Obsidian',
                chakraElement: 'Root Chakra • Earth Element',
                advice: 'Black Tourmaline helps create grounded boundaries near home entryways or office desks.',
                url: config.urls.shop + '?meaning=protection',
            },
            {
                key: 'focus',
                label: 'Confidence & Mental Focus',
                crystal: 'Tiger Eye & Lapis',
                chakraElement: 'Solar Plexus / Throat • Fire, Earth & Water',
                advice: 'Tiger Eye encourages steadiness and decisive focus during busy workdays.',
                url: config.urls.shop + '?meaning=confidence-focus',
            },
            {
                key: 'meditation',
                label: 'Spiritual Healing & Clarity',
                crystal: 'Clear Quartz & Labradorite',
                chakraElement: 'All Chakras • Universal Balance',
                advice: 'Clear Quartz amplifies quiet daily intention and pairs effortlessly with every crystal.',
                url: config.urls.crystals,
            },
        ],
        form: {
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
        messages: [],
        nextMsgId: 1,

        init() {
            this.resetMenu(false);
        },

        toggle() {
            this.open = !this.open;
            if (this.open) {
                if (!this.form.preferred_date) {
                    this.form.preferred_date = config.minDate || '';
                }
                if (this.bookingCardStep === 'schedule' && this.dateSlots.length === 0) {
                    this.fetchDateSlots();
                }
                this.scrollToBottom();
            }
        },

        resetMenu(pushNotice) {
            this.bookingError = '';
            this.form.practice = 'Personal Consultation';
            if (!this.form.preferred_date) {
                this.form.preferred_date = config.minDate || '';
            }
            this.bookingCardStep = 'schedule';
            this.messages = [];
            this.nextMsgId = 1;
            this.messages.push({
                id: this.nextMsgId++,
                sender: 'bot',
                showBookingWidget: true,
                text: 'Namaste! Choose your date and available slot (40-min ₹1,100 or 10-min Crystal Consultation ₹250) below:',
            });
            this.fetchDateSlots();
            this.scrollToBottom();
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

        openBookingFlow() {
            this.bookingError = '';
            this.form.practice = 'Personal Consultation';
            this.bookingCardStep = 'schedule';
            if (!this.form.preferred_date) {
                this.form.preferred_date = config.minDate || '';
            }
            this.fetchDateSlots();
            this.pushUser('Book Consultation');
            this.pushBot('Select your preferred date and available slot (40-min ₹1,100 or 10-min Crystal ₹250):', {
                showBookingWidget: true,
            });
        },

        selectBookingPractice(practiceKey) {
            this.form.practice = practiceKey;
            this.bookingError = '';
            this.bookingCardStep = 'schedule';
            this.fetchDateSlots();
            this.scrollToBottom();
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
                const firstOpen = this.dateSlots.find(s => !s.is_booked);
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
            this.form.preferred_time = slot.time_range + ' (' + slot.duration_minutes + ' min)';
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

        openCrystalFinder() {
            this.bookingCardStep = null;
            this.pushUser('Help me choose a Crystal');
            this.pushBot('Select your main goal or intention to get an instant recommendation:', {
                showCrystalGoals: true,
            });
        },

        pickCrystalGoal(goal) {
            this.pushUser(goal.label);
            this.pushBot(
                'Recommended: ' + goal.crystal + ' (' + goal.chakraElement + '). ' + goal.advice,
                {
                    actionButtons: [
                        { label: 'Explore Matching Collection', url: goal.url, primary: true },
                        { label: 'View All 30 Crystals', url: config.urls.crystals },
                        { label: 'Book Personal Guidance', action: 'book' },
                    ],
                }
            );
        },

        openShopMenu() {
            this.pushUser('Explore Shop & Gifting');
            this.pushBot('Browse our ethically sourced collections curated for everyday mindfulness:', {
                actionButtons: [
                    { label: 'Shop All Products', url: config.urls.shop, primary: true },
                    { label: 'Crystal Collection (30 Guide)', url: config.urls.crystals },
                    { label: 'Gifting & Corporate Boxes', url: config.urls.gifting },
                    { label: 'View Gallery (10 Photos)', url: config.urls.gallery },
                ],
            });
        },

        openOrderHelp() {
            this.pushUser('Track Order / Account');
            this.pushBot('You can check live order status using your Order Number or log in to My Orders:', {
                actionButtons: [
                    { label: 'Track Order Status', url: config.urls.track, primary: true },
                    { label: 'Customer Login / My Orders', url: config.urls.login },
                    { label: 'Install Mobile App Guide', url: config.urls.contact },
                ],
            });
        },

        handleActionButton(btn) {
            if (btn.url) {
                if (btn.external) {
                    window.open(btn.url, '_blank', 'noopener');
                } else {
                    window.location.href = btn.url;
                }
                return;
            }
            if (btn.action === 'book') {
                this.openBookingFlow();
            } else if (btn.action === 'crystals') {
                this.openCrystalFinder();
            } else if (btn.action === 'menu') {
                this.resetMenu(true);
            }
        },

        sendUserMessage() {
            const text = (this.inputText || '').trim();
            if (!text || this.submitting) return;
            this.inputText = '';
            this.pushUser(text);

            const q = text.toLowerCase();

            // Check matching crystal goals by keyword
            if (q.includes('wealth') || q.includes('money') || q.includes('job') || q.includes('business') || q.includes('pyrite') || q.includes('citrine')) {
                this.pickCrystalGoal(this.crystalGoals[0]);
                return;
            }
            if (q.includes('love') || q.includes('relation') || q.includes('marriage') || q.includes('rose')) {
                this.pickCrystalGoal(this.crystalGoals[1]);
                return;
            }
            if (q.includes('peace') || q.includes('stress') || q.includes('sleep') || q.includes('calm') || q.includes('amethyst')) {
                this.pickCrystalGoal(this.crystalGoals[2]);
                return;
            }
            if (q.includes('protect') || q.includes('negativ') || q.includes('evil') || q.includes('tourmaline')) {
                this.pickCrystalGoal(this.crystalGoals[3]);
                return;
            }
            if (q.includes('book') || q.includes('consult') || q.includes('appoint') || q.includes('tarot') || q.includes('numerology') || q.includes('healing') || q.includes('session')) {
                this.openBookingFlow();
                return;
            }
            if (q.includes('crystal') || q.includes('stone') || q.includes('chakra') || q.includes('recommend')) {
                this.openCrystalFinder();
                return;
            }
            if (q.includes('order') || q.includes('track') || q.includes('login') || q.includes('account')) {
                this.openOrderHelp();
                return;
            }
            if (q.includes('certif') || q.includes('diploma') || q.includes('ankita')) {
                this.pushBot('Ankita Garg is a certified Lal Kitab Astrologer & Crystal Healer from Academy Of Vedic Vidya.', {
                    actionButtons: [
                        { label: 'View Official Certificates', url: config.urls.certificates, primary: true },
                        { label: 'About Ankita Garg', url: config.urls.about },
                    ],
                });
                return;
            }
            if (q.includes('whatsapp') || q.includes('call') || q.includes('phone') || q.includes('contact')) {
                this.pushBot('Connect directly on WhatsApp at ' + config.whatsappDisplay + '.', {
                    actionButtons: [
                        { label: 'Open WhatsApp Now', url: config.urls.whatsapp, external: true, primary: true },
                        { label: 'Contact & Install App Page', url: config.urls.contact },
                    ],
                });
                return;
            }

            this.pushBot('Select your preferred date and available consultation slot below:', {
                showBookingWidget: true,
            });
            this.bookingCardStep = 'schedule';
            this.fetchDateSlots();
        },

        async submitBookingForm() {
            this.bookingError = '';

            if (!this.form.practice) {
                this.form.practice = 'Personal Consultation';
            }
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
                    const firstErr = data?.errors ? Object.values(data.errors)[0]?.[0] : (data?.message || 'Could not save booking. Please check details.');
                    this.bookingError = firstErr;
                    return;
                }

                this.lastBooking = data.booking;
                this.bookingCardStep = 'done';
                this.scrollToBottom();
            } catch (e) {
                this.bookingError = 'Network issue while submitting. Please try again or tap WhatsApp below.';
            } finally {
                this.submitting = false;
            }
        },
    };
}
