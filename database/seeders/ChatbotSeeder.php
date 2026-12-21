<?php

namespace Database\Seeders;

use App\Models\ChatbotFaq;
use App\Models\ChatbotIntent;
use App\Models\ChatbotIntentKeyword;
use App\Models\ChatbotProductIntention;
use App\Models\ChatbotProductMapping;
use App\Models\Meaning;
use App\Models\Product;
use App\Services\Chatbot\InputNormalizerService;
use Illuminate\Database\Seeder;

class ChatbotSeeder extends Seeder
{
    public function run(): void
    {
        $normalizer = new InputNormalizerService();

        $this->seedIntents($normalizer);
        $this->seedFaqs();
        $this->seedProductIntentionsAndMappings();
    }

    private function seedIntents(InputNormalizerService $normalizer): void
    {
        $definitions = [
            [
                'slug' => 'order_tracking',
                'name' => 'Order Tracking',
                'category' => 'commerce',
                'priority' => 90,
                'confidence_threshold' => 1.00,
                'handler_key' => 'order_tracking',
                'response_template' => 'Please share your Order Number and registered email/phone to view live order & courier status.',
                'keywords' => [
                    ['where is my order', 'phrase', false, 1.8],
                    ['track order', 'phrase', false, 1.8],
                    ['track my order', 'phrase', false, 2.0],
                    ['order status', 'phrase', false, 1.7],
                    ['mera order', 'phrase', true, 1.7],
                    ['order kaha hai', 'phrase', true, 1.8],
                    ['kab aayega', 'phrase', true, 1.4],
                    ['order', 'contains', false, 1.0],
                    ['tracking', 'contains', true, 1.2],
                    ['courier', 'contains', true, 1.1],
                    ['dispatch', 'contains', true, 1.0],
                ],
            ],
            [
                'slug' => 'consultation_booking',
                'name' => 'Consultation Booking',
                'category' => 'consultation',
                'priority' => 88,
                'confidence_threshold' => 1.00,
                'handler_key' => 'consultation_booking',
                'response_template' => 'Choose a date to check available 40-min (₹1,100) & 10-min Crystal Consultation (₹250) slots.',
                'keywords' => [
                    ['book consultation', 'phrase', false, 2.0],
                    ['book a consultation', 'phrase', false, 2.0],
                    ['book slot', 'phrase', false, 1.9],
                    ['book appointment', 'phrase', true, 1.9],
                    ['consultation book', 'phrase', true, 1.8],
                    ['consultation', 'contains', false, 1.2],
                    ['appointment', 'contains', true, 1.3],
                    ['numerology', 'contains', true, 1.2],
                    ['tarot', 'contains', true, 1.2],
                    ['lal kitab', 'phrase', true, 1.5],
                    ['ankita', 'contains', true, 1.1],
                    ['slot', 'contains', true, 1.1],
                ],
            ],
            [
                'slug' => 'add_to_cart',
                'name' => 'Add to Cart',
                'category' => 'commerce',
                'priority' => 85,
                'confidence_threshold' => 1.00,
                'handler_key' => 'add_to_cart',
                'response_template' => 'Adding the selected item to your Sacred Bag.',
                'keywords' => [
                    ['add to cart', 'phrase', false, 2.0],
                    ['add to bag', 'phrase', true, 2.0],
                    ['buy now', 'phrase', true, 1.7],
                    ['cart me dalo', 'phrase', true, 1.8],
                    ['bag me add', 'phrase', true, 1.8],
                ],
            ],
            [
                'slug' => 'gift_finder',
                'name' => 'Gift Finder',
                'category' => 'catalog',
                'priority' => 82,
                'confidence_threshold' => 1.00,
                'handler_key' => 'gift_finder',
                'response_template' => 'Tell me who the gift is for and your budget to find thoughtful Crystal ऊर्जा gift picks.',
                'keywords' => [
                    ['find a gift', 'phrase', false, 1.9],
                    ['need a gift', 'phrase', false, 1.9],
                    ['gift', 'contains', false, 1.6],
                    ['gifting', 'contains', true, 1.6],
                    ['present', 'contains', true, 1.2],
                    ['hamper', 'contains', true, 1.5],
                    ['tohfa', 'contains', true, 1.5],
                    ['uphar', 'contains', true, 1.5],
                    ['birthday', 'contains', true, 1.4],
                    ['anniversary', 'contains', true, 1.4],
                    ['corporate gift', 'phrase', true, 1.7],
                ],
            ],
            [
                'slug' => 'contact_support',
                'name' => 'Contact Support',
                'category' => 'support',
                'priority' => 80,
                'confidence_threshold' => 1.00,
                'handler_key' => 'contact_support',
                'response_template' => 'You can reach our Crystal ऊर्जा support team directly via WhatsApp, phone, or email.',
                'keywords' => [
                    ['talk to support', 'phrase', false, 2.0],
                    ['human agent', 'phrase', true, 2.0],
                    ['customer care', 'phrase', true, 1.9],
                    ['support', 'contains', false, 1.5],
                    ['whatsapp', 'contains', true, 1.5],
                    ['contact', 'contains', true, 1.2],
                    ['madad', 'contains', true, 1.4],
                    ['help', 'contains', true, 1.1],
                    ['call', 'contains', true, 1.0],
                ],
            ],
            [
                'slug' => 'product_comparison',
                'name' => 'Product Comparison',
                'category' => 'catalog',
                'priority' => 78,
                'confidence_threshold' => 1.00,
                'handler_key' => 'product_comparison',
                'response_template' => 'Here is a side-by-side comparison from our catalog.',
                'keywords' => [
                    ['difference between', 'phrase', false, 1.9],
                    ['compare', 'contains', false, 1.8],
                    ['vs', 'contains', true, 1.5],
                    ['better between', 'phrase', true, 1.7],
                    ['fark', 'contains', true, 1.4],
                ],
            ],
            [
                'slug' => 'product_price',
                'name' => 'Product Price Inquiry',
                'category' => 'catalog',
                'priority' => 75,
                'confidence_threshold' => 1.00,
                'handler_key' => 'product_price',
                'response_template' => 'Here is the current catalog pricing.',
                'keywords' => [
                    ['how much', 'phrase', false, 1.9],
                    ['kitne ka', 'phrase', true, 2.0],
                    ['kya rate', 'phrase', true, 1.9],
                    ['price', 'contains', false, 2.0],
                    ['cost', 'contains', true, 1.7],
                    ['rate', 'contains', true, 1.5],
                    ['daam', 'contains', true, 1.8],
                    ['bhav', 'contains', true, 1.6],
                    ['kimat', 'contains', true, 1.8],
                ],
            ],
            [
                'slug' => 'product_availability',
                'name' => 'Product Availability',
                'category' => 'catalog',
                'priority' => 75,
                'confidence_threshold' => 1.00,
                'handler_key' => 'product_availability',
                'response_template' => 'Here is live stock availability from Crystal ऊर्जा.',
                'keywords' => [
                    ['in stock', 'phrase', false, 1.8],
                    ['out of stock', 'phrase', true, 1.8],
                    ['available', 'contains', false, 1.5],
                    ['availability', 'contains', true, 1.6],
                    ['stock', 'contains', true, 1.5],
                    ['milega', 'contains', true, 1.4],
                    ['hai kya', 'phrase', true, 1.3],
                ],
            ],
            [
                'slug' => 'product_details',
                'name' => 'Product & Crystal Details',
                'category' => 'catalog',
                'priority' => 72,
                'confidence_threshold' => 1.00,
                'handler_key' => 'product_details',
                'response_template' => 'Here are authentic crystal and product specifications.',
                'keywords' => [
                    ['which crystal', 'phrase', false, 1.8],
                    ['benefits', 'contains', true, 1.5],
                    ['chakra', 'contains', true, 1.5],
                    ['planet', 'contains', true, 1.4],
                    ['fayde', 'contains', true, 1.5],
                    ['details', 'contains', false, 1.4],
                    ['50gm', 'contains', true, 1.4],
                    ['100gm', 'contains', true, 1.4],
                    ['meditation', 'contains', true, 1.3],
                ],
            ],
            [
                'slug' => 'consultation_info',
                'name' => 'Consultation Information',
                'category' => 'consultation',
                'priority' => 70,
                'confidence_threshold' => 1.00,
                'handler_key' => 'consultation_info',
                'response_template' => 'Consultations are 40-min sessions (₹1,100) and quick Crystal Consultations are 10-min sessions (₹250).',
                'keywords' => [
                    ['consultation fee', 'phrase', false, 2.0],
                    ['consultation price', 'phrase', true, 2.0],
                    ['session duration', 'phrase', true, 1.9],
                    ['40 min', 'phrase', true, 1.6],
                    ['10 min', 'phrase', true, 1.6],
                    ['1100', 'contains', true, 1.4],
                    ['250', 'contains', true, 1.4],
                    ['crystal consultation', 'phrase', true, 1.8],
                    ['how consultation works', 'phrase', true, 1.8],
                ],
            ],
            [
                'slug' => 'product_recommendation',
                'name' => 'Intention Recommendation',
                'category' => 'catalog',
                'priority' => 68,
                'confidence_threshold' => 1.00,
                'handler_key' => 'product_recommendation',
                'response_template' => 'Let me suggest authentic crystals tailored to your intention.',
                'keywords' => [
                    ['positive energy', 'phrase', false, 1.8],
                    ['peace and meditation', 'phrase', true, 1.8],
                    ['growth and abundance', 'phrase', true, 1.8],
                    ['recommend', 'contains', false, 1.5],
                    ['suggest', 'contains', true, 1.5],
                    ['wealth', 'contains', true, 1.4],
                    ['abundance', 'contains', true, 1.4],
                    ['love', 'contains', true, 1.4],
                    ['relationship', 'contains', true, 1.4],
                    ['peace', 'contains', true, 1.4],
                    ['protection', 'contains', true, 1.4],
                    ['confidence', 'contains', true, 1.4],
                    ['focus', 'contains', true, 1.4],
                    ['nazar', 'contains', true, 1.4],
                    ['shanti', 'contains', true, 1.4],
                    ['dhan', 'contains', true, 1.4],
                    ['paisa', 'contains', true, 1.3],
                ],
            ],
            [
                'slug' => 'shipping_policy',
                'name' => 'Shipping & Delivery Policy',
                'category' => 'policy',
                'priority' => 65,
                'confidence_threshold' => 1.00,
                'handler_key' => 'shipping_policy',
                'response_template' => 'Orders are typically dispatched within 24–48 business hours with Pan-India tracked shipping.',
                'keywords' => [
                    ['how long does delivery take', 'phrase', false, 2.0],
                    ['shipping policy', 'phrase', false, 1.9],
                    ['free shipping', 'phrase', true, 1.7],
                    ['delivery time', 'phrase', true, 1.8],
                    ['shipping', 'contains', false, 1.5],
                    ['delivery', 'contains', true, 1.4],
                    ['kitne din', 'phrase', true, 1.6],
                    ['deliver', 'contains', true, 1.3],
                ],
            ],
            [
                'slug' => 'return_policy',
                'name' => 'Return & Refund Policy',
                'category' => 'policy',
                'priority' => 65,
                'confidence_threshold' => 1.00,
                'handler_key' => 'return_policy',
                'response_template' => 'Eligible unused items in original packaging may be returned within 7 days of delivery.',
                'keywords' => [
                    ['return policy', 'phrase', false, 2.0],
                    ['refund policy', 'phrase', true, 2.0],
                    ['cancel order', 'phrase', true, 1.7],
                    ['return', 'contains', false, 1.5],
                    ['refund', 'contains', true, 1.6],
                    ['exchange', 'contains', true, 1.4],
                    ['wapas', 'contains', true, 1.5],
                ],
            ],
            [
                'slug' => 'payment_info',
                'name' => 'Payment Information',
                'category' => 'policy',
                'priority' => 65,
                'confidence_threshold' => 1.00,
                'handler_key' => 'payment_info',
                'response_template' => 'We support Manual UPI and Bank Transfer payments. Cash on Delivery (COD) is not available.',
                'keywords' => [
                    ['cash on delivery', 'phrase', false, 1.9],
                    ['payment method', 'phrase', true, 1.8],
                    ['bank transfer', 'phrase', true, 1.8],
                    ['cod', 'contains', true, 1.7],
                    ['upi', 'contains', true, 1.6],
                    ['payment', 'contains', false, 1.4],
                    ['pay', 'contains', true, 1.1],
                ],
            ],
            [
                'slug' => 'product_search',
                'name' => 'Product Search',
                'category' => 'catalog',
                'priority' => 60,
                'confidence_threshold' => 1.00,
                'handler_key' => 'product_search',
                'response_template' => 'Here are products from our live catalog matching your request.',
                'keywords' => [
                    ['show me', 'phrase', false, 0.9],
                    ['explore products', 'phrase', true, 1.5],
                    ['bracelet', 'contains', false, 1.3],
                    ['bracelets', 'contains', true, 1.3],
                    ['rudraksha', 'contains', false, 1.4],
                    ['pyrite', 'contains', false, 1.4],
                    ['rose quartz', 'phrase', false, 1.5],
                    ['amethyst', 'contains', false, 1.4],
                    ['citrine', 'contains', false, 1.4],
                    ['selenite', 'contains', false, 1.4],
                    ['tourmaline', 'contains', false, 1.4],
                    ['aventurine', 'contains', false, 1.4],
                    ['clear quartz', 'phrase', false, 1.5],
                    ['carnelian', 'contains', false, 1.4],
                    ['fluorite', 'contains', false, 1.4],
                    ['amazonite', 'contains', false, 1.4],
                    ['tumbles', 'contains', true, 1.3],
                    ['crystal', 'contains', false, 1.0],
                    ['crystals', 'contains', true, 1.0],
                    ['dikhao', 'contains', true, 1.0],
                    ['chahiye', 'contains', true, 0.9],
                ],
            ],
            [
                'slug' => 'greeting',
                'name' => 'Greeting',
                'category' => 'smalltalk',
                'priority' => 20,
                'confidence_threshold' => 1.00,
                'handler_key' => 'greeting',
                'response_template' => 'Namaste! Welcome to Crystal ऊर्जा Assistant — Your Personal Spiritual Shopping Assistant. How can I help you today?',
                'keywords' => [
                    ['namaste', 'contains', true, 1.4],
                    ['hello', 'contains', false, 1.3],
                    ['hi', 'phrase', false, 1.1],
                    ['hey', 'phrase', true, 1.1],
                    ['hii', 'phrase', true, 1.1],
                    ['good morning', 'phrase', true, 1.4],
                    ['good evening', 'phrase', true, 1.4],
                    ['ram ram', 'phrase', true, 1.4],
                ],
            ],
            [
                'slug' => 'thanks',
                'name' => 'Thanks',
                'category' => 'smalltalk',
                'priority' => 20,
                'confidence_threshold' => 1.00,
                'handler_key' => 'thanks',
                'response_template' => 'You are most welcome! May your journey be filled with calm and clarity.',
                'keywords' => [
                    ['thank you', 'phrase', false, 1.5],
                    ['thanks', 'contains', false, 1.4],
                    ['dhanyawad', 'contains', true, 1.4],
                    ['shukriya', 'contains', true, 1.4],
                    ['helpful', 'contains', true, 1.1],
                ],
            ],
            [
                'slug' => 'goodbye',
                'name' => 'Goodbye',
                'category' => 'smalltalk',
                'priority' => 20,
                'confidence_threshold' => 1.00,
                'handler_key' => 'goodbye',
                'response_template' => 'Namaste! Feel free to reach out anytime you need crystal or consultation support.',
                'keywords' => [
                    ['goodbye', 'contains', false, 1.5],
                    ['bye', 'phrase', false, 1.4],
                    ['see you', 'phrase', true, 1.4],
                    ['alvida', 'contains', true, 1.4],
                ],
            ],
            [
                'slug' => 'unknown',
                'name' => 'Unknown Fallback',
                'category' => 'fallback',
                'priority' => 1,
                'confidence_threshold' => 0.00,
                'handler_key' => 'unknown',
                'response_template' => "I'm sorry, I couldn't match that exact question. Please choose one of the options below or reach out to our human support team:",
                'keywords' => [],
            ],
        ];

        foreach ($definitions as $def) {
            $keywords = $def['keywords'];
            unset($def['keywords']);

            $intent = ChatbotIntent::updateOrCreate(
                ['slug' => $def['slug']],
                $def + ['is_system' => true, 'is_active' => true]
            );

            foreach ($keywords as [$rawKeyword, $matchType, $isSynonym, $weight]) {
                $norm = $normalizer->normalize($rawKeyword)['normalized'];
                if ($norm === '') {
                    continue;
                }

                ChatbotIntentKeyword::updateOrCreate(
                    [
                        'intent_id' => $intent->id,
                        'normalized_keyword' => $norm,
                        'match_type' => $matchType,
                    ],
                    [
                        'keyword' => $rawKeyword,
                        'is_synonym' => $isSynonym,
                        'weight' => $weight,
                        'is_active' => true,
                    ]
                );
            }
        }
    }

    private function seedFaqs(): void
    {
        $faqs = [
            [
                'slug' => 'shipping-policy',
                'question' => 'How long does shipping and delivery take?',
                'category' => 'shipping',
                'keywords' => 'shipping,delivery,dispatch,free shipping,1499,courier',
                'answer' => 'Orders are typically dispatched within 24–48 business hours with live tracking. Standard Spiritual Delivery takes 4–7 business days (₹99, complimentary above ₹1,499) and Express Priority Dispatch takes 2–3 business days (₹199).',
                'action_label' => 'Shipping Policy',
                'linked_page_slug' => 'shipping-policy',
                'sort_order' => 1,
            ],
            [
                'slug' => 'return-policy',
                'question' => 'What is the return, refund, and order cancellation policy?',
                'category' => 'returns',
                'keywords' => 'return,refund,exchange,cancel order,7 days,damaged',
                'answer' => 'Eligible unused items in original packaging may be returned within 7 days of delivery. Pending orders can also be cancelled online directly from your My Orders page before dispatch.',
                'action_label' => 'Return Policy',
                'linked_page_slug' => 'return-and-refund-policy',
                'sort_order' => 2,
            ],
            [
                'slug' => 'payment-methods',
                'question' => 'What payment methods are accepted? Is COD available?',
                'category' => 'payments',
                'keywords' => 'payment,upi,bank transfer,cod,cash on delivery',
                'answer' => 'Crystal ऊर्जा accepts Manual UPI and Bank Transfer payments. Cash on Delivery (COD) is currently not available.',
                'action_label' => 'Go to Checkout',
                'linked_page_slug' => 'checkout',
                'sort_order' => 3,
            ],
            [
                'slug' => 'consultation-details',
                'question' => 'How do consultations work and what is the fee?',
                'category' => 'consultation',
                'keywords' => 'consultation,40 min,10 min,1100,250,crystal consultation,ankita,slot,appointment,numerology,tarot',
                'answer' => 'Online one-on-one Astrology & Personal consultations are 40-minute sessions (₹1,100), and focused Crystal Consultations are 10-minute sessions (₹250). You can choose your preferred plan, date, and slot on our /book page.',
                'action_label' => 'Book Consultation',
                'linked_page_slug' => 'book',
                'sort_order' => 4,
            ],
            [
                'slug' => 'authenticity-certificates',
                'question' => 'Are Crystal ऊर्जा crystals and Rudraksha natural and certified?',
                'category' => 'crystals',
                'keywords' => 'authentic,certificate,certified,diploma,natural,original,fake',
                'answer' => 'All crystals and Rudraksha pieces are natural, quality-inspected, and carefully packaged prior to dispatch. You can inspect our authenticity standards and official diplomas on our Certificates page.',
                'action_label' => 'View Certificates',
                'linked_page_slug' => 'certificates',
                'sort_order' => 5,
            ],
        ];

        foreach ($faqs as $faq) {
            ChatbotFaq::updateOrCreate(
                ['slug' => $faq['slug']],
                $faq + ['is_active' => true]
            );
        }
    }

    private function seedProductIntentionsAndMappings(): void
    {
        $meaningsBySlug = Meaning::pluck('id', 'slug');

        $intentions = [
            [
                'slug' => 'positive-energy',
                'name' => 'Positive Energy',
                'tagline' => 'Uplifting clarity & energetic cleansing',
                'keywords' => 'positive energy,positivity,vibrations,cleanse,cleansing,selenite,clear quartz,aura',
                'linked_meaning_id' => $meaningsBySlug['healing-meditation'] ?? null,
                'sort_order' => 1,
                'product_terms' => ['Clear Quartz', 'Selenite', 'Amethyst', 'Multi Fluorite'],
            ],
            [
                'slug' => 'love-relationships',
                'name' => 'Love & Relationships',
                'tagline' => 'Compassion, emotional warmth & harmony',
                'keywords' => 'love,relationship,marriage,harmony,heart,rose quartz,kunzite,moon stone',
                'linked_meaning_id' => $meaningsBySlug['love-harmony'] ?? null,
                'sort_order' => 2,
                'product_terms' => ['Rose Quartz', 'Kunzite', 'Moon Stone', '2 Mukhi'],
            ],
            [
                'slug' => 'peace-meditation',
                'name' => 'Peace & Meditation',
                'tagline' => 'Grounding stillness, restful sleep & calm mind',
                'keywords' => 'peace,meditation,calm,sleep,stress,anxiety,relax,shanti,amethyst,howlite',
                'linked_meaning_id' => $meaningsBySlug['calm-peace'] ?? null,
                'sort_order' => 3,
                'product_terms' => ['Amethyst', 'Howlite', 'Selenite', '5 Mukhi', 'Clear Quartz'],
            ],
            [
                'slug' => 'growth-abundance',
                'name' => 'Growth & Abundance',
                'tagline' => 'Prosperity, business momentum & mindful wealth',
                'keywords' => 'growth,abundance,wealth,money,prosperity,business,career,success,dhan,paisa,pyrite,citrine,aventurine',
                'linked_meaning_id' => $meaningsBySlug['wealth-abundance'] ?? null,
                'sort_order' => 4,
                'product_terms' => ['Pyrite', 'Citrine', 'Green Aventurine', '7 Mukhi'],
            ],
            [
                'slug' => 'protection',
                'name' => 'Protection',
                'tagline' => 'Shielding aura & grounded energetic boundaries',
                'keywords' => 'protection,protect,negative energy,evil eye,nazar,grounding,tourmaline,obsidian,hakik',
                'linked_meaning_id' => $meaningsBySlug['protection'] ?? null,
                'sort_order' => 5,
                'product_terms' => ['Black Tourmaline', 'Black Obsidian', 'Sulemani Hakik', 'Tiger Eye'],
            ],
            [
                'slug' => 'confidence',
                'name' => 'Confidence',
                'tagline' => 'Courage, vitality & decisive self-assurance',
                'keywords' => 'confidence,courage,bold,self esteem,strength,tiger eye,carnelian,red jasper,blood stone',
                'linked_meaning_id' => $meaningsBySlug['confidence-focus'] ?? null,
                'sort_order' => 6,
                'product_terms' => ['Tiger Eye', 'Carnelian', 'Red Jasper', 'Blood Stone'],
            ],
            [
                'slug' => 'focus',
                'name' => 'Focus',
                'tagline' => 'Mental clarity, study & steady concentration',
                'keywords' => 'focus,study,concentration,clarity,memory,mind,lapis,sodalite,fluorite,amazonite',
                'linked_meaning_id' => $meaningsBySlug['confidence-focus'] ?? null,
                'sort_order' => 7,
                'product_terms' => ['Multi Fluorite', 'Lapis Lazuli', 'Sodalite', 'Amazonite', 'Clear Quartz'],
            ],
            [
                'slug' => 'gifting',
                'name' => 'Gifting',
                'tagline' => 'Curated spiritual gift hampers & meaningful keepsakes',
                'keywords' => 'gift,gifting,present,birthday,anniversary,hamper,festive,corporate,tohfa',
                'linked_meaning_id' => null,
                'sort_order' => 8,
                'product_terms' => ['Rose Quartz', 'Pyrite', 'Amethyst', 'Clear Quartz', '7 Mukhi'],
            ],
        ];

        $allActiveProducts = Product::active()->get();

        foreach ($intentions as $item) {
            $terms = $item['product_terms'];
            unset($item['product_terms']);

            $intention = ChatbotProductIntention::updateOrCreate(
                ['slug' => $item['slug']],
                $item + ['is_active' => true]
            );

            $matchedProducts = $allActiveProducts->filter(function (Product $product) use ($terms, $intention) {
                if ($intention->linked_meaning_id && $product->meanings()->where('meanings.id', $intention->linked_meaning_id)->exists()) {
                    return true;
                }
                if ($intention->slug === 'gifting' && $product->giftingCategories()->exists()) {
                    return true;
                }
                foreach ($terms as $term) {
                    if (stripos($product->name, $term) !== false) {
                        return true;
                    }
                }

                return false;
            })->values();

            $priority = 1;
            foreach ($matchedProducts as $product) {
                ChatbotProductMapping::updateOrCreate(
                    [
                        'intention_id' => $intention->id,
                        'product_id' => $product->id,
                    ],
                    [
                        'priority_order' => $priority++,
                        'is_active' => true,
                    ]
                );
            }
        }
    }
}
