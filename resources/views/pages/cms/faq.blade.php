@extends('layouts.app')

@section('title', ($page->seo_title ?: $page->title) . ' — Crystal ऊर्जा')
@section('meta_description', $page->seo_description ?: 'Answers on crystal authenticity, cleansing, care, payments, COD, shipping timelines, and unboxing video claims at Crystal ऊर्जा.')

@php
    $supportEmail = \App\Models\Setting::getValue('support_email', 'care@divineastrology.com');
    $supportPhone = \App\Models\Setting::getValue('support_phone', '+91 95753 70343');

    $faqGroups = [
        [
            'title' => 'Authenticity & Product Quality',
            'items' => [
                [
                    'q' => 'Are Crystal ऊर्जा crystals and Rudraksha 100% natural and genuine?',
                    'a' => '<p>Yes, absolutely. Crystal ऊर्जा guarantees that every crystal, tumble stone, raw cluster, wand, and bracelet is crafted from 100% authentic, earth-mined minerals. Our Rudraksha beads (including 2, 5, and 7 Mukhi varieties) are genuine organic botanical seeds harvested from natural trees. We never sell artificial glass, molded plastic, dyed acrylic, or reconstituted resin imitations.</p>',
                ],
                [
                    'q' => 'Why does my crystal look slightly different from the product photo on the website?',
                    'a' => '<p>Crystals are natural geological formations created deep within the Earth over millennia. As a result, no two natural stones are identical. Natural variations in color saturation, internal clouding, mineral inclusions, striations, and slight differences in bead diameter or shape are normal. These unique characteristics confirm that your piece is genuine natural stone, rather than a factory-molded synthetic replica.</p>',
                ],
                [
                    'q' => 'Are your crystals and Rudraksha cleansed and energized before shipping?',
                    'a' => '<p>Yes. Before packing, every Crystal ऊर्जा product undergoes physical inspection, gentle energetic cleansing (utilizing sound frequencies, Selenite charging, or herbal smoke), and is handled with mindful positive intent so that it reaches your home ready for your spiritual practices.</p>',
                ],
            ],
        ],
        [
            'title' => 'Choosing & Caring for Your Crystals',
            'items' => [
                [
                    'q' => 'I am completely new to crystals—where should I begin?',
                    'a' => '<p class="mb-3">Beginning a crystal journey is guided by personal intuition and daily intentions. For newcomers, we recommend:</p>
                        <ul class="list-disc pl-5 space-y-1.5">
                            <li><strong>Rose Quartz:</strong> For cultivating unconditional love, emotional healing, and gentle relationships.</li>
                            <li><strong>Amethyst:</strong> For stress relief, mental peace, restful sleep, and deeper meditation.</li>
                            <li><strong>Green Aventurine:</strong> For opportunities, personal growth, heart chakra balance, and vitality.</li>
                            <li><strong>Citrine &amp; Pyrite:</strong> For attracting abundance, career success, focus, and financial confidence.</li>
                            <li><strong>Black Tourmaline:</strong> For shielding against negative vibrations, psychic protection, and energetic grounding.</li>
                            <li><strong>5 Mukhi Rudraksha:</strong> For daily balance, calm awareness, and overall well-being.</li>
                        </ul>
                        <p class="mt-3">Feel free to connect with our team on WhatsApp (' . e($supportPhone) . ') for personalized guidance based on your current focus.</p>',
                ],
                [
                    'q' => 'Do crystals produce immediate results?',
                    'a' => '<p>Crystals and sacred Rudraksha beads function as energetic anchors and mindfulness tools that work alongside your focused thoughts, lifestyle habits, and actions. Metaphysical and energetic responses are subtle and vary from individual to individual. Wear or keep your crystals consistently with a clear, positive intention to support your daily mindfulness.</p>',
                ],
                [
                    'q' => 'How should I cleanse and care for my crystal bracelets and stones?',
                    'a' => '<p class="mb-3">To maintain the energetic and physical quality of your crystals:</p>
                        <ul class="list-disc pl-5 space-y-1.5">
                            <li><strong>Energetic Cleansing:</strong> Place your crystals on a Selenite charging plate, set them near natural moonlight overnight, or pass them through the smoke of natural incense or white sage.</li>
                            <li><strong>Physical Care:</strong> Keep crystals away from harsh chemicals, bleach, cosmetics, body sprays, and perfumes.</li>
                            <li><strong>Water Precautions:</strong> Soft or iron-rich minerals—such as Selenite, Pyrite, Malachite, and Hematite—should never be soaked in water, as this can degrade their surface or cause oxidation.</li>
                            <li><strong>Elastic Care:</strong> Put on and take off elastic bead bracelets gently by rolling them over your hand rather than over-stretching the cord.</li>
                        </ul>',
                ],
            ],
        ],
        [
            'title' => 'Orders, Payments & Cancellations',
            'items' => [
                [
                    'q' => 'What payment methods are accepted?',
                    'a' => '<p class="mb-3">We accept a comprehensive range of secure payment options across India, including:</p>
                        <ul class="list-disc pl-5 space-y-1.5">
                            <li>UPI (Google Pay, PhonePe, Paytm, BHIM)</li>
                            <li>Credit &amp; Debit Cards (Visa, MasterCard, RuPay, American Express)</li>
                            <li>Net Banking across all major Indian banks</li>
                            <li>Verified Digital Wallets</li>
                            <li>Cash on Delivery (COD) on eligible domestic postal codes</li>
                        </ul>',
                ],
                [
                    'q' => 'Is Cash on Delivery (COD) available for my location?',
                    'a' => '<p>Yes, Cash on Delivery is offered for most serviceable pin codes across India for orders up to ₹7,000. For security and logistics reliability, every COD order undergoes manual verification via WhatsApp or phone call prior to dispatch. Orders exceeding ₹7,000 must be prepaid.</p>',
                ],
                [
                    'q' => 'How do I know my order has been confirmed?',
                    'a' => '<p>The moment your order is placed, an automated confirmation message containing your Order ID and itemized summary is sent to your registered email address and WhatsApp number. Once dispatched, you will receive real-time courier tracking details.</p>',
                ],
                [
                    'q' => 'Can I cancel or modify my order after placing it?',
                    'a' => '<p>You may request an order cancellation while your order is still in the "Processing" stage prior to packing and courier dispatch. Once a shipping label is generated or the order is handed to the courier, cancellation is not possible. Custom-sized, personalized, or specially consecrated items cannot be cancelled once work or energizing rituals have commenced.</p>',
                ],
            ],
        ],
        [
            'title' => 'Shipping, Packaging & Returns',
            'items' => [
                [
                    'q' => 'How do you ensure delicate crystal items arrive without damage?',
                    'a' => '<p>Every item is wrapped in multi-layered, shock-absorbent cushioning, bubble protection, and reinforced outer corrugated boxes designed to withstand standard shipping conditions across India.</p>',
                ],
                [
                    'q' => 'How long does delivery take, and how do I track my parcel?',
                    'a' => '<p>Orders are typically dispatched from our facility within 1–3 business days. Delivery across metro cities generally takes 2–4 business days post-dispatch, while tier-2, tier-3, and regional pin codes take 4–7 business days. You will receive an Air Waybill (AWB) number and direct tracking link via SMS and WhatsApp once the package is on its way.</p>',
                ],
                [
                    'q' => 'What should I do if I receive a damaged, broken, or incorrect item?',
                    'a' => '<p>In the rare event of transit damage or a packing error, record a continuous, unedited 360-degree unboxing video starting from the sealed outer courier parcel before opening it. Contact our support team via email (<a href="mailto:' . e($supportEmail) . '" class="underline text-celestial">' . e($supportEmail) . '</a>) or WhatsApp (' . e($supportPhone) . ') within 24–48 hours of delivery with your Order ID, photographs, and the video. Our team will verify the claim and arrange a replacement or refund.</p>',
                ],
            ],
        ],
    ];

    $jsonFlags = JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE;
    $faqEntities = [];
    foreach ($faqGroups as $group) {
        foreach ($group['items'] as $item) {
            $faqEntities[] = [
                '@type' => 'Question',
                'name' => $item['q'],
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($item['a']), ENT_QUOTES, 'UTF-8'))),
                ],
            ];
        }
    }
    $faqPageLd = [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => $faqEntities,
    ];
    $breadcrumbLd = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => $page->title, 'item' => route('pages.faq')],
        ],
    ];
@endphp

@push('meta')
    <script type="application/ld+json">{!! json_encode($faqPageLd, $jsonFlags) !!}</script>
    <script type="application/ld+json">{!! json_encode($breadcrumbLd, $jsonFlags) !!}</script>
@endpush

@section('content')
    <div class="bg-ivory-soft border-b border-ivory-deep py-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-breadcrumb :items="[['label' => $page->title]]" />
            <span class="mt-4 eyebrow-label">
                <i data-lucide="sparkles" class="w-3.5 h-3.5"></i>
                A Few Things You Might Be Wondering
            </span>
            <h1 class="mt-2 font-serif text-4xl sm:text-5xl font-semibold text-celestial">{{ $page->title }}</h1>
            <p class="mt-3 text-sm sm:text-base text-ink-muted max-w-2xl">
                Click any question below to expand clear answers about authenticity, crystal care, payments, shipping, and returns.
            </p>
        </div>
    </div>

    <div class="bg-cream-band py-14 sm:py-16" x-data="{ openFaq: '0-0' }">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            @foreach ($faqGroups as $groupIndex => $group)
                <section>
                    <h2 class="font-serif text-2xl sm:text-3xl font-medium text-celestial mb-5">
                        {{ $group['title'] }}
                    </h2>

                    <div class="divide-y divide-[#E3D9EA] border-y border-[#E3D9EA]">
                        @foreach ($group['items'] as $itemIndex => $item)
                            @php $key = $groupIndex . '-' . $itemIndex; @endphp
                            <div>
                                <button
                                    type="button"
                                    @click="openFaq = openFaq === '{{ $key }}' ? null : '{{ $key }}'"
                                    class="w-full py-5 flex items-center justify-between gap-4 text-left text-sm sm:text-base font-medium text-ink hover:text-[#5B3A62] transition"
                                >
                                    <span>{{ $item['q'] }}</span>
                                    <span class="text-lg text-[#5B3A62] shrink-0" x-text="openFaq === '{{ $key }}' ? '−' : '+'"></span>
                                </button>
                                <div x-show="openFaq === '{{ $key }}'" x-cloak class="pb-5 text-sm leading-relaxed text-ink-muted">
                                    {!! $item['a'] !!}
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endforeach

            <div class="rounded-3xl border border-ivory-deep bg-white p-8 text-center shadow-card">
                <h3 class="font-serif text-2xl font-medium text-celestial">Still have a question?</h3>
                <p class="mt-2 text-sm text-ink-muted">
                    Our team is available Monday to Saturday, 10:00 AM – 6:00 PM IST.
                </p>
                <div class="mt-6 flex flex-col sm:flex-row justify-center gap-3">
                    <a href="{{ route('contact') }}" class="btn-gold px-6 py-3 text-sm inline-flex items-center justify-center">
                        Contact Support
                    </a>
                    <a href="{{ route('shop') }}" class="rounded-full border border-[#E3D9EA] px-6 py-3 text-sm font-medium text-celestial hover:bg-ivory-soft transition inline-flex items-center justify-center">
                        Explore Collection
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
