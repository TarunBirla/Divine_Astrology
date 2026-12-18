<?php

namespace Database\Seeders;

use App\Models\Page;
use App\Models\Setting;
use Illuminate\Database\Seeder;

class PolicyPagesSeeder extends Seeder
{
    public function run(): void
    {
        $supportEmail = Setting::getValue('support_email', 'care@divineastrology.com');
        $supportPhone = Setting::getValue('support_phone', '+91 95753 70343');
        $storeAddress = Setting::getValue('store_address', 'Jaipur & Mumbai, India');
        $siteUrl = rtrim((string) config('app.url', 'https://crystalurja.com'), '/');

        foreach (self::pages($supportEmail, $supportPhone, $storeAddress, $siteUrl) as $page) {
            Page::updateOrCreate(
                ['slug' => $page['slug']],
                $page + ['is_active' => true]
            );
        }
    }

    /**
     * @return array<int, array<string, string>>
     */
    public static function pages(
        string $supportEmail = 'care@divineastrology.com',
        string $supportPhone = '+91 95753 70343',
        string $storeAddress = 'Jaipur & Mumbai, India',
        string $siteUrl = 'https://crystalurja.com'
    ): array {
        $eEmail = e($supportEmail);
        $ePhone = e($supportPhone);
        $eAddr = e($storeAddress);
        $eUrl = e($siteUrl);

        $brandDetailsHtml = <<<HTML
<div class="not-prose mb-8 rounded-2xl border border-ivory-deep bg-ivory-soft p-6">
    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-celestial">Brand Details &amp; Official Contact Information</p>
    <ul class="mt-3 space-y-1.5 text-sm text-ink-soft">
        <li><strong>Brand Name:</strong> Crystal ऊर्जा</li>
        <li><strong>Tagline:</strong> A Brand of Divine Blessing | Crystals • Rudraksha • Healing Energy</li>
        <li><strong>Website URL:</strong> {$eUrl}</li>
        <li><strong>Support Email:</strong> <a href="mailto:{$eEmail}" class="underline text-celestial">{$eEmail}</a></li>
        <li><strong>WhatsApp Support:</strong> {$ePhone}</li>
        <li><strong>Registered Office / Address:</strong> {$eAddr}</li>
        <li><strong>Support Hours:</strong> Monday – Saturday, 10:00 AM – 6:00 PM IST</li>
        <li><strong>Effective Date:</strong> December 2026</li>
    </ul>
</div>
HTML;

        return [
            [
                'title' => 'Terms and Conditions',
                'slug' => 'terms-and-conditions',
                'seo_title' => 'Terms and Conditions — Crystal ऊर्जा',
                'seo_description' => 'Master Terms and Conditions governing access, purchases, authenticity, orders, cancellations, and spiritual wellness disclaimers at Crystal ऊर्जा.',
                'content' => $brandDetailsHtml . <<<HTML
<h2>Section 1: Terms and Conditions</h2>

<h3>1.1 Introduction &amp; Acceptance</h3>
<p>Welcome to Crystal ऊर्जा ("A Brand of Divine Blessing"). These Terms and Conditions ("Terms") govern your access to, browsing of, and purchases made through Crystal ऊर्जा's official website, associated domains, mobile applications, and authorized ordering channels, including our official WhatsApp and social media business interfaces.</p>
<p>By visiting our website, creating an account, or purchasing any products, you confirm that you are at least 18 years of age (or are accessing the platform under the active supervision of a parent or legal guardian) and agree to be legally bound by these Terms, along with our Privacy Policy, Shipping Policy, and Return and Refund Policy. If you do not agree to these Terms, you must discontinue using our services. Crystal ऊर्जा reserves the right to modify, amend, or update these Terms periodically. Any such updates apply prospectively and take effect immediately upon being posted on this webpage.</p>

<h3>1.2 Products, Authenticity &amp; Natural Variations</h3>
<p>Crystal ऊर्जा specializes in 100% genuine, earth-mined healing crystals (including raw specimens, tumbled stones, wands, pyramids, and handcrafted crystal bracelets across varieties such as Amethyst, Rose Quartz, Citrine, Pyrite, Green Aventurine, Black Tourmaline, Tiger Eye, Clear Quartz, Selenite, Labradorite, Lapis Lazuli, and others), authentic natural 2, 5, and 7 Mukhi Rudraksha beads, and holistic energy products.</p>
<p><strong>Natural Variations:</strong> Every crystal and Rudraksha bead is an authentic, natural creation of the Earth. Therefore, slight variations in color intensity, shading, internal mineral inclusions, micro-veins, natural striations, bead symmetry, and dimensions are completely normal. These natural characteristics serve as authentic proof of an unheated, untreated, and genuine earth-formed mineral or organic seed, rather than a defect. While we strive to photograph products accurately in natural lighting, display settings on individual monitors or mobile devices may slightly alter visual tones.</p>

<h3>1.3 Orders, Pricing &amp; Payments</h3>
<p>All prices displayed on our website are denominated in Indian Rupees (INR ₹) and are inclusive of applicable Goods and Services Tax (GST) unless explicitly indicated otherwise during the checkout process. Crystal ऊर्जा reserves the right to revise pricing, promotional offerings, and product availability without prior notice.</p>
<p>We accept various payment methods, including Unified Payments Interface (UPI), major domestic and international credit cards, debit cards, net banking, certified digital wallets, and Cash on Delivery (COD) on eligible domestic pin codes.</p>
<p>An automated order confirmation email or WhatsApp notification acknowledges the receipt of your order request. Crystal ऊर्जा reserves the explicit right to cancel or decline any order prior to dispatch for reasons including, but not limited to, pricing errors, inventory discrepancies, unserviceable delivery locations, or suspected fraudulent transactions. If a prepaid order is cancelled by Crystal ऊर्जा, the entire transaction amount will be refunded to the original payment source.</p>

<h3>1.4 Order Cancellation</h3>
<p>Standard retail orders may be requested for cancellation only while they remain in the "Processing" stage, strictly prior to shipping label generation and physical courier handover. Once an order has entered dispatch status, cancellation is no longer feasible, and the order will follow standard delivery procedures.</p>
<p>Customized, bespoke, size-tailored, or specially consecrated/energized items cannot be cancelled, modified, or exchanged once preparation, sizing, or Vedic ritual energizing has commenced, except where mandated by statutory consumer regulations or in the event Crystal ऊर्जा cannot fulfill the requested order.</p>

<h3>1.5 Shipping, Returns &amp; Refunds</h3>
<p>All aspects concerning shipping schedules, transit handling, delivery timelines, and COD processing are regulated by our <a href="/shipping-policy">Shipping Policy</a>. Eligibility for replacements, returns, reverse pick-ups, and refunds is strictly governed by our <a href="/return-and-refund-policy">Return and Refund Policy</a>.</p>

<h3>1.6 Intellectual Property &amp; Acceptable Use</h3>
<p>All digital and physical assets available on this website—including the Crystal ऊर्जा trademark, "A Brand of Divine Blessing" moniker, celestial crescent moon branding, curated product photography, videography, textual descriptions, designs, packaging artwork, and user interfaces—are the proprietary intellectual property of Crystal ऊर्जा. Reproduction, digital scraping, unauthorized duplication, re-uploading, or commercial exploitation of any site content without prior written permission is prohibited.</p>
<p>Users agree not to exploit the website for unlawful, deceitful, or abusive pursuits; introduce malicious software or code; reverse engineer any system component; or tamper with the checkout, database, or server infrastructure.</p>

<h3>1.7 Spiritual Wellness Disclaimer &amp; Limitation of Liability</h3>
<p>Crystal ऊर्जा's crystals, Rudraksha beads, and healing energy accessories are provided as holistic instruments for mindfulness, spiritual alignment, meditation, energy balance, and personal well-being. They do NOT constitute, replace, or substitute for certified medical diagnosis, clinical healthcare, psychological counseling, financial planning, or professional legal advice. Always seek the advice of a licensed healthcare practitioner regarding physical or mental health conditions.</p>
<p>Individual spiritual and metaphysical experiences are personal and subjective; Crystal ऊर्जा makes no express warranties or guarantees regarding specific life transformations, financial windfalls, physical cures, or metaphysical outcomes. To the fullest extent permitted by applicable Indian law, Crystal ऊर्जा, its founders, and associated partners shall not be held liable for any indirect, incidental, punitive, or consequential damages resulting from the use or inability to use our products or website.</p>

<h3>1.8 Third-Party Integrations &amp; Governing Law</h3>
<p>Our digital platform integrates trusted third-party service providers, including payment gateways, logistics aggregators, and live communication channels. Crystal ऊर्जा does not control and is not liable for external policies, website uptimes, or operational standards of these third parties.</p>
<p>These Terms and Conditions shall be interpreted, construed, and enforced in accordance with the laws of the Republic of India, including the Information Technology Act, 2000, and the Consumer Protection Act, 2019. Any legal disputes, claims, or proceedings arising out of or related to these Terms shall be subject to the exclusive jurisdiction of the competent courts in New Delhi, India.</p>
HTML,
            ],
            [
                'title' => 'Privacy Policy',
                'slug' => 'privacy-policy',
                'seo_title' => 'Privacy Policy — Crystal ऊर्जा',
                'seo_description' => 'Learn how Crystal ऊर्जा collects, uses, secures, and protects your personal data under Indian IT Act 2000 and DPDPA 2023.',
                'content' => $brandDetailsHtml . <<<HTML
<h2>Section 2: Privacy Policy</h2>

<h3>2.1 Commitment &amp; Consent</h3>
<p>Crystal ऊर्जा values the trust you place in us and is dedicated to safeguarding your personal data. This Privacy Policy details our protocols regarding the collection, processing, storage, and protection of your personal information in compliance with the Information Technology Act, 2000, the Information Technology (Reasonable Security Practices and Procedures and Sensitive Personal Data or Information) Rules, 2011, and the Digital Personal Data Protection Act, 2023 (DPDPA).</p>
<p>By using our website, registering an account, or interacting with our brand via WhatsApp, you provide consent to the collection and operational processing of your personal information as defined in this policy.</p>

<h3>2.2 Information We Collect</h3>
<p>We collect personal data that you voluntarily provide, as well as data gathered automatically through technology:</p>
<ul>
    <li><strong>Personal Identifiers &amp; Contact Details:</strong> Full name, residential or commercial shipping address, billing address, email address, and mobile/WhatsApp contact number.</li>
    <li><strong>Order &amp; Transaction Data:</strong> Records of purchased items, bead customizations, ring or wrist sizes, transaction IDs, order histories, and special delivery notes.</li>
    <li><strong>Payment Data:</strong> Crystal ऊर्जा does NOT collect, capture, or store sensitive financial credentials—such as full credit/debit card numbers, CVVs, card expiration dates, or bank/UPI PINs—on our databases. All financial transactions are directly routed through end-to-end encrypted, RBI-authorized, PCI-DSS compliant payment gateways.</li>
    <li><strong>Technical &amp; Usage Analytics:</strong> IP addresses, operating system details, browser variations, access timestamps, visited URLs, and on-site navigation paths recorded via cookies.</li>
    <li><strong>Support Interactions:</strong> Saved transcripts of spiritual consultation requests, crystal care inquiries, feedback, WhatsApp chats, and customer service correspondence.</li>
</ul>

<h3>2.3 How We Use Your Information</h3>
<p>Crystal ऊर्जा utilizes collected data for specific, legitimate business purposes:</p>
<ul>
    <li>Fulfilling, energizing, assembling, packaging, and delivering your ordered crystal and spiritual products.</li>
    <li>Communicating shipment updates, live tracking links, and operational order notifications through automated email, SMS, and WhatsApp messages.</li>
    <li>Providing tailored crystal advice, Rudraksha sizing recommendations, and prompt customer service assistance.</li>
    <li>Mitigating fraud, authenticating high-value or Cash on Delivery (COD) shipments, and verifying user identity.</li>
    <li>Analyzing browsing metrics to enhance platform responsiveness, catalog discovery, and checkout performance.</li>
    <li>Delivering curated spiritual guides, festival blessing updates, and exclusive promotional offers (strictly with clear, self-service opt-out options).</li>
</ul>

<h3>2.4 Cookies &amp; Tracking Technologies</h3>
<p>Our platform deploys transient session cookies and persistent tracking tokens to ensure necessary website functionality, keep selected items within your shopping bag, save your preferences, and assess marketing efficiency. You can manage or disable cookie permissions within your personal browser settings; however, disabling functional cookies may impair shopping cart functions and site performance.</p>

<h3>2.5 Sharing &amp; Disclosure of Information</h3>
<p>Crystal ऊर्जा will never sell, lease, barter, or distribute your private personal data to third-party data aggregators. We share strictly necessary operational data under non-disclosure obligations with vetted partners:</p>
<ul>
    <li><strong>Logistics &amp; Courier Services:</strong> Carrier partners (e.g., Delhivery, Blue Dart, DTDC, India Post) to physically transport and deliver your parcels.</li>
    <li><strong>Payment Processors:</strong> RBI-authorized payment processors to authenticate and finalize secure transactions.</li>
    <li><strong>Cloud &amp; Communication Partners:</strong> Secure cloud storage and transactional messaging providers (SMS and WhatsApp Business APIs).</li>
    <li><strong>Legal &amp; Statutory Compliance:</strong> Authorized enforcement agencies or regulatory bodies when required under applicable Indian statutory laws, court summons, or regulatory compliance mandates.</li>
    <li><strong>Business Reorganization:</strong> In the scenario of a merger, acquisition, or brand consolidation, customer records will be transferred to the successor entity under terms consistent with this Privacy Policy.</li>
</ul>

<h3>2.6 Data Security &amp; Retention</h3>
<p>We enforce administrative, technical, and physical security measures, including 256-bit Secure Socket Layer (SSL/HTTPS) encryption, restricted access protocols, and firewall protections to prevent unauthorized exposure, alteration, or theft of your data.</p>
<p>Your personal details are retained only as long as necessary to satisfy order fulfillment, uphold warranty or exchange periods, address dispute resolutions, and maintain statutory audit standards under Indian accounting and tax legislation.</p>

<h3>2.7 Your Rights &amp; Opt-Out Choices</h3>
<p>Under applicable Indian data privacy regulations, you are entitled to:</p>
<ul>
    <li>Review, verify, or update the personal data held within your user account.</li>
    <li>Request the complete erasure of your non-transactional personal data from our active marketing lists.</li>
    <li>Revoke promotional marketing consent at any point by utilizing the "Unsubscribe" link in our emails or messaging "STOP" on our official WhatsApp business channel.</li>
</ul>

<h3>2.8 Children's Privacy &amp; Policy Updates</h3>
<p>Our website and products are intended for adults. We do not knowingly harvest information from minors under 18 years of age without explicit parental or guardian permission. Crystal ऊर्जा reserves the right to revise this Privacy Policy at our discretion; revised dates will be displayed at the head of the document.</p>

<h3>2.9 Grievance Redressal</h3>
<p>In compliance with the Information Technology Act, 2000, and the Digital Personal Data Protection Act, 2023, the contact details for our Grievance Officer are:</p>
<ul>
    <li><strong>Designation:</strong> Grievance Officer, Crystal ऊर्जा</li>
    <li><strong>Email:</strong> <a href="mailto:{$eEmail}" class="underline text-celestial">{$eEmail}</a></li>
    <li><strong>Registered Address:</strong> {$eAddr}</li>
    <li><strong>Response Timeline:</strong> We acknowledge all privacy grievances within 48 hours and work toward resolution within 30 days of receipt.</li>
</ul>
HTML,
            ],
            [
                'title' => 'Frequently Asked Questions',
                'slug' => 'faq',
                'seo_title' => 'Frequently Asked Questions (FAQs) — Crystal ऊर्जा',
                'seo_description' => 'Answers on crystal authenticity, cleansing, care, payments, COD, shipping timelines, and unboxing video claims at Crystal ऊर्जा.',
                'content' => <<<HTML
<h2>Section 3: Frequently Asked Questions (FAQs)</h2>

<h3>A. Authenticity &amp; Product Quality</h3>

<h4>Q1. Are Crystal ऊर्जा crystals and Rudraksha 100% natural and genuine?</h4>
<p>Yes, absolutely. Crystal ऊर्जा guarantees that every crystal, tumble stone, raw cluster, wand, and bracelet is crafted from 100% authentic, earth-mined minerals. Our Rudraksha beads (including 2, 5, and 7 Mukhi varieties) are genuine organic botanical seeds harvested from natural trees. We never sell artificial glass, molded plastic, dyed acrylic, or reconstituted resin imitations.</p>

<h4>Q2. Why does my crystal look slightly different from the product photo on the website?</h4>
<p>Crystals are natural geological formations created deep within the Earth over millennia. As a result, no two natural stones are identical. Natural variations in color saturation, internal clouding, mineral inclusions, striations, and slight differences in bead diameter or shape are normal. These unique characteristics confirm that your piece is genuine natural stone, rather than a factory-molded synthetic replica.</p>

<h4>Q3. Are your crystals and Rudraksha cleansed and energized before shipping?</h4>
<p>Yes. Before packing, every Crystal ऊर्जा product undergoes physical inspection, gentle energetic cleansing (utilizing sound frequencies, Selenite charging, or herbal smoke), and is handled with mindful positive intent so that it reaches your home ready for your spiritual practices.</p>

<h3>B. Choosing &amp; Caring for Your Crystals</h3>

<h4>Q4. I am completely new to crystals—where should I begin?</h4>
<p>Beginning a crystal journey is guided by personal intuition and daily intentions. For newcomers, we recommend:</p>
<ul>
    <li><strong>Rose Quartz:</strong> For cultivating unconditional love, emotional healing, and gentle relationships.</li>
    <li><strong>Amethyst:</strong> For stress relief, mental peace, restful sleep, and deeper meditation.</li>
    <li><strong>Green Aventurine:</strong> For opportunities, personal growth, heart chakra balance, and vitality.</li>
    <li><strong>Citrine &amp; Pyrite:</strong> For attracting abundance, career success, focus, and financial confidence.</li>
    <li><strong>Black Tourmaline:</strong> For shielding against negative vibrations, psychic protection, and energetic grounding.</li>
    <li><strong>5 Mukhi Rudraksha:</strong> For daily balance, calm awareness, and overall well-being.</li>
</ul>
<p>Feel free to connect with our team on WhatsApp ({$ePhone}) for personalized guidance based on your current focus.</p>

<h4>Q5. Do crystals produce immediate results?</h4>
<p>Crystals and sacred Rudraksha beads function as energetic anchors and mindfulness tools that work alongside your focused thoughts, lifestyle habits, and actions. Metaphysical and energetic responses are subtle and vary from individual to individual. Wear or keep your crystals consistently with a clear, positive intention to support your daily mindfulness.</p>

<h4>Q6. How should I cleanse and care for my crystal bracelets and stones?</h4>
<p>To maintain the energetic and physical quality of your crystals:</p>
<ul>
    <li><strong>Energetic Cleansing:</strong> Place your crystals on a Selenite charging plate, set them near natural moonlight overnight, or pass them through the smoke of natural incense or white sage.</li>
    <li><strong>Physical Care:</strong> Keep crystals away from harsh chemicals, bleach, cosmetics, body sprays, and perfumes.</li>
    <li><strong>Water Precautions:</strong> Soft or iron-rich minerals—such as Selenite, Pyrite, Malachite, and Hematite—should never be soaked in water, as this can degrade their surface or cause oxidation.</li>
    <li><strong>Elastic Care:</strong> Put on and take off elastic bead bracelets gently by rolling them over your hand rather than over-stretching the cord.</li>
</ul>

<h3>C. Orders, Payments &amp; Cancellations</h3>

<h4>Q7. What payment methods are accepted?</h4>
<p>We accept a comprehensive range of secure payment options across India, including:</p>
<ul>
    <li>UPI (Google Pay, PhonePe, Paytm, BHIM)</li>
    <li>Credit &amp; Debit Cards (Visa, MasterCard, RuPay, American Express)</li>
    <li>Net Banking across all major Indian banks</li>
    <li>Verified Digital Wallets</li>
    <li>Cash on Delivery (COD) on eligible domestic postal codes</li>
</ul>

<h4>Q8. Is Cash on Delivery (COD) available for my location?</h4>
<p>Yes, Cash on Delivery is offered for most serviceable pin codes across India for orders up to ₹7,000. For security and logistics reliability, every COD order undergoes manual verification via WhatsApp or phone call prior to dispatch. Orders exceeding ₹7,000 must be prepaid.</p>

<h4>Q9. How do I know my order has been confirmed?</h4>
<p>The moment your order is placed, an automated confirmation message containing your Order ID and itemized summary is sent to your registered email address and WhatsApp number. Once dispatched, you will receive real-time courier tracking details.</p>

<h4>Q10. Can I cancel or modify my order after placing it?</h4>
<p>You may request an order cancellation while your order is still in the "Processing" stage prior to packing and courier dispatch. Once a shipping label is generated or the order is handed to the courier, cancellation is not possible. Custom-sized, personalized, or specially consecrated items cannot be cancelled once work or energizing rituals have commenced.</p>

<h3>D. Shipping, Packaging &amp; Returns</h3>

<h4>Q11. How do you ensure delicate crystal items arrive without damage?</h4>
<p>Every item is wrapped in multi-layered, shock-absorbent cushioning, bubble protection, and reinforced outer corrugated boxes designed to withstand standard shipping conditions across India.</p>

<h4>Q12. How long does delivery take, and how do I track my parcel?</h4>
<p>Orders are typically dispatched from our facility within 1–3 business days. Delivery across metro cities generally takes 2–4 business days post-dispatch, while tier-2, tier-3, and regional pin codes take 4–7 business days. You will receive an Air Waybill (AWB) number and direct tracking link via SMS and WhatsApp once the package is on its way.</p>

<h4>Q13. What should I do if I receive a damaged, broken, or incorrect item?</h4>
<p>In the rare event of transit damage or a packing error, record a continuous, unedited 360-degree unboxing video starting from the sealed outer courier parcel before opening it. Contact our support team via email (<a href="mailto:{$eEmail}" class="underline text-celestial">{$eEmail}</a>) or WhatsApp ({$ePhone}) within 24–48 hours of delivery with your Order ID, photographs, and the video. Our team will verify the claim and arrange a replacement or refund.</p>
HTML,
            ],
            [
                'title' => 'Shipping Policy',
                'slug' => 'shipping-policy',
                'seo_title' => 'Shipping Policy — Crystal ऊर्जा',
                'seo_description' => 'Domestic and international shipping coverage, packaging standards, dispatch timelines, shipping charges, COD rules, and tracking at Crystal ऊर्जा.',
                'content' => <<<HTML
<h2>Section 4: Shipping Policy</h2>

<h3>4.1 Shipping Coverage</h3>
<p>Crystal ऊर्जा provides domestic shipping across India, serving major metropolitan centers, tier-1, tier-2, and tier-3 cities, along with rural postal codes via established domestic courier services (including Blue Dart, Delhivery, DTDC, FedEx, and India Post).</p>
<p><em>(International shipping may be activated on our checkout portal for select overseas destinations. When active, overseas deliveries are handled via registered international air couriers; international customs duties, cross-border import fees, and destination tariffs remain the sole responsibility of the customer).</em></p>

<h3>4.2 Packaging Standards</h3>
<p>Due to the delicate structure of natural crystal clusters, wands, and polished gemstones, our fulfillment team follows a strict multi-layer protective packaging standard. Items are cushioned with shock-absorbent materials and boxed in sturdy containers to protect against impacts, vibration, and environmental moisture during transport.</p>

<h3>4.3 Order Processing &amp; Delivery Timelines</h3>
<ul>
    <li><strong>Dispatch Processing Time:</strong> All standard in-stock orders are processed, cleansed, and dispatched within 1–3 business days (Monday through Saturday, excluding public holidays). Orders requiring custom bracelet sizing or specific spiritual energizing rituals may require 1–2 additional business days.</li>
    <li><strong>Transit Timelines (India):</strong>
        <ul>
            <li><strong>Metropolitan Cities:</strong> 2 to 4 business days post-dispatch.</li>
            <li><strong>Rest of India &amp; Interior Regions:</strong> 4 to 7 business days post-dispatch.</li>
        </ul>
    </li>
    <li><strong>Operational Note:</strong> Transit times are estimates provided by logistics carriers and may be subject to minor delays during extreme weather events, regional strikes, national elections, peak festive seasons, or remote transit checkpoints.</li>
</ul>

<h3>4.4 Shipping Charges</h3>
<div class="overflow-x-auto">
    <table>
        <thead>
            <tr>
                <th>Order Type</th>
                <th>Cart Value / Destination</th>
                <th>Shipping Fee</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><strong>Prepaid Orders (Domestic)</strong></td>
                <td>Orders ₹999 and above</td>
                <td><strong>FREE Standard Shipping</strong></td>
            </tr>
            <tr>
                <td><strong>Prepaid Orders (Domestic)</strong></td>
                <td>Orders below ₹999</td>
                <td>Flat ₹70 across India</td>
            </tr>
            <tr>
                <td><strong>Cash on Delivery (COD)</strong></td>
                <td>Eligible orders up to ₹7,000</td>
                <td>Flat ₹80 COD processing fee</td>
            </tr>
            <tr>
                <td><strong>International Orders</strong></td>
                <td>Overseas destinations</td>
                <td>Calculated at checkout by weight &amp; destination</td>
            </tr>
        </tbody>
    </table>
</div>

<h3>4.5 Cash on Delivery (COD) Policy</h3>
<ul>
    <li>Cash on Delivery is available exclusively within India for orders up to a maximum cart value of ₹7,000. Orders above this threshold must be completed using prepaid digital payment methods.</li>
    <li>To prevent frivolous orders and failed delivery attempts, all COD purchases undergo automated or manual verification via WhatsApp or telephone. Unverified orders after 48 hours may be cancelled automatically.</li>
    <li>Please ensure exact cash is available at the time of delivery, as delivery personnel do not always carry balance change.</li>
    <li>Repeated, unexcused refusals of confirmed COD orders at the doorstep may result in the suspension of COD privileges for that customer account or delivery address.</li>
</ul>

<h3>4.6 Tracking Your Order</h3>
<p>Upon dispatch, a shipping notification containing the Air Waybill (AWB) number, logistics partner name, and a live web tracking link will be sent to your registered email address and WhatsApp number. Please allow 12 to 24 hours for the carrier system to update the initial scan status.</p>

<h3>4.7 Undelivered, Returned, or Incorrect-Address Shipments</h3>
<ul>
    <li><strong>Address Accuracy:</strong> Customers are responsible for providing complete shipping addresses, including landmarks, correct postal codes, and reachable phone numbers.</li>
    <li><strong>Failed Delivery Attempts:</strong> Couriers will attempt delivery up to three (3) times. If an order is returned to our facility ("Return to Origin" / RTO) due to an incorrect address, non-availability, or refusal to accept, re-dispatch charges will apply to send the package again. Original shipping costs remain non-refundable.</li>
    <li><strong>Delivery Discrepancies:</strong> If your tracking link marks the parcel as "Delivered" but you have not received it, you must alert Crystal ऊर्जा support within 24–48 hours to initiate an official courier investigation. Inquiries raised beyond 48 hours cannot be processed effectively by courier partners.</li>
</ul>
HTML,
            ],
            [
                'title' => 'Return and Refund Policy',
                'slug' => 'return-and-refund-policy',
                'seo_title' => 'Return and Refund Policy — Crystal ऊर्जा',
                'seo_description' => 'Eligibility for returns, replacements, unboxing video claims, reverse pickups, refund timelines, and bracelet size exchanges at Crystal ऊर्जा.',
                'content' => <<<HTML
<h2>Section 5: Return and Refund Policy</h2>

<h3>5.1 Return &amp; Replacement Eligibility</h3>
<p>At Crystal ऊर्जा, every crystal, Rudraksha, and energy product is hand-selected, verified for authenticity, cleansed, and packed with care. Because of the personal energetic nature of spiritual products, we operate a replacement and return policy strictly for items that arrive compromised.</p>
<p>Returns, replacements, or refunds will be approved ONLY if:</p>
<ul>
    <li>The product arrives physically broken, cracked, chipped, or damaged during transit.</li>
    <li>The product has an inherent manufacturing defect (e.g., defective clasps or broken elastic cords upon arrival).</li>
    <li>An incorrect item or missing product was delivered compared to your confirmed invoice.</li>
</ul>

<h3>5.2 Mandatory Reporting Window &amp; Unboxing Video Protocol</h3>
<p>To maintain fairness and process claims efficiently:</p>
<ul>
    <li><strong>Reporting Window:</strong> Any transit breakage, defect, incorrect delivery, or missing item must be formally reported within 24–48 hours of receipt (and within 7 days for verified hidden manufacturing defects).</li>
    <li><strong>Unboxing Video Requirement:</strong> Customers must provide a continuous, unedited 360-degree unboxing video starting from the sealed, untampered parcel showing the outer shipping label clearly, through the opening and inspection of the items. This unboxing video serves as direct proof to hold logistics carriers accountable for transit damage.</li>
</ul>
<p><em>(Note: This standard operational claims process does not waive or limit your statutory consumer rights under the Consumer Protection Act, 2019, where other credible evidence of transit failure or defect may be evaluated).</em></p>

<h3>5.3 Non-Returnable &amp; Non-Refundable Situations</h3>
<p>Crystal ऊर्जा will not authorize returns, exchanges, or refunds for:</p>
<ul>
    <li><strong>Subjective Preferences:</strong> Change of mind, personal disinterest, buyer's remorse, or differing personal aesthetic expectations after delivery.</li>
    <li><strong>Inherent Geological Characteristics:</strong> Normal, natural inclusions, minor color shade shifts, raw matrix textures, and slight bead size variations inherent to genuine earth-mined crystals and Rudraksha seeds.</li>
    <li><strong>Post-Delivery Damage:</strong> Items damaged due to mishandling, dropping, exposure to water, salt baths, harsh perfumes, chemical exposure, or excessive stretching of bracelet elastics after receipt.</li>
    <li><strong>Energized &amp; Custom Items:</strong> Products tailored to custom wrist sizes, consecrated under specific buyer names, or customized on special request.</li>
    <li><strong>Sale &amp; Promotional Items:</strong> Products designated as Non-Returnable on clearance sales, or digital gift cards.</li>
    <li><strong>Outer Packaging Wear:</strong> Minor scuffs or indentations on the external shipping carton where the inner product and presentation box remain undamaged.</li>
</ul>

<h3>5.4 Return Process &amp; Reverse Pickups</h3>
<ol>
    <li><strong>Initiate Request:</strong> Email our team at <a href="mailto:{$eEmail}" class="underline text-celestial">{$eEmail}</a> or send a WhatsApp message to {$ePhone} with your Order ID, itemized description of the issue, clear photos, and the mandatory unboxing video.</li>
    <li><strong>Review &amp; Approval:</strong> Our quality assurance desk will review the documentation within 24–48 hours.</li>
    <li><strong>Reverse Pickup:</strong> Upon approval, we will schedule a reverse pickup through our logistics network at no extra cost to you. If your postal code is outside reverse-pickup coverage zones, we will ask you to ship the item via India Post or a standard courier, reimbursing reasonable, approved shipping costs upon receipt of the postage slip.</li>
    <li><strong>Condition on Return:</strong> Returned merchandise must include its original presentation box, tags, authenticity cards, and any included accessories, packed safely to prevent secondary damage during return transit.</li>
</ol>

<h3>5.5 Replacements &amp; Refund Timelines</h3>
<ul>
    <li><strong>Replacements:</strong> Once the damaged or incorrect item is verified (or inspected at our warehouse), a fresh replacement piece will be dispatched within 1–2 business days, subject to inventory availability. If an identical crystal is unavailable, you may choose an equivalent item or a complete refund.</li>
    <li><strong>Prepaid Order Refunds:</strong> Approved refunds are initiated within 5–7 business days directly to the original payment source (credit/debit card, net banking, or UPI account). Post-issuance, bank processing may take an additional 3–5 business days to reflect on your statement.</li>
    <li><strong>Cash on Delivery (COD) Refunds:</strong> Refunds for verified COD orders will be processed via direct bank NEFT transfer or UPI payout once you provide confirmed account details.</li>
    <li><strong>Store Credit Option:</strong> Customers may also elect to receive an immediate Crystal ऊर्जा digital credit voucher valid for 12 months on any catalog product.</li>
</ul>

<h3>5.6 Bracelet Size Exchanges</h3>
<p>We understand wrist fits may occasionally need adjustment:</p>
<ul>
    <li>If you mistakenly ordered the incorrect size for an unworn, unaltered standard bracelet, you may request a size exchange within 48 hours of delivery.</li>
    <li>Size exchanges are subject to stock availability. Because the initial fulfillment was accurate, two-way courier shipping expenses for size exchanges are covered by the customer. The bracelet must be returned in brand-new, unworn condition with original packaging intact.</li>
</ul>

<h3>5.7 Customer Service &amp; Grievance Contact</h3>
<p>To request a return, exchange, or refund, contact our customer desk during operational hours (Monday to Saturday, 10:00 AM – 6:00 PM IST):</p>
<ul>
    <li><strong>Support Email:</strong> <a href="mailto:{$eEmail}" class="underline text-celestial">{$eEmail}</a></li>
    <li><strong>WhatsApp Support:</strong> {$ePhone}</li>
    <li><strong>Registered Address:</strong> {$eAddr}</li>
</ul>
<p>All legitimate claims are acknowledged within 48 business hours and handled in accordance with the Consumer Protection (E-Commerce) Rules, 2020.</p>
HTML,
            ],
        ];
    }
}
