<?php

namespace App\Services\Chatbot;

use App\Http\Controllers\BookingController;
use App\Models\ChatbotConversation;
use App\Models\ChatbotFaq;
use App\Models\ChatbotIntent;
use App\Models\ChatbotMessage;
use App\Models\ChatbotProductIntention;
use App\Models\ConsultationSlot;
use App\Models\Crystal;
use App\Models\GiftingCategory;
use App\Models\Order;
use App\Models\Page;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Setting;
use App\Models\ShippingMethod;
use App\Models\User;
use App\Services\CartService;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ChatbotEngineService
{
    private const SEARCH_STOP_WORDS = [
        'show', 'me', 'find', 'search', 'looking', 'for', 'need', 'want', 'buy', 'get', 'give',
        'price', 'cost', 'rate', 'how', 'much', 'is', 'the', 'a', 'an', 'of', 'in', 'with',
        'available', 'stock', 'details', 'detail', 'about', 'tell', 'which', 'crystal', 'crystals',
        'product', 'products', 'please', 'plz', 'can', 'i', 'do', 'you', 'have', 'any', 'best',
        'suggest', 'recommend', 'recommendation', 'under', 'below', 'within', 'rs', 'inr', 'rupees',
        'kitne', 'ka', 'hai', 'dikhao', 'chahiye', 'batao', 'ke', 'liye', 'compare', 'difference',
        'between', 'vs', 'and', 'or', 'to', 'on', 'associated',
    ];

    public function __construct(
        private readonly InputNormalizerService $normalizer,
        private readonly IntentDetectorService $detector,
        private readonly ConversationStateService $stateService,
        private readonly CartService $cartService
    ) {
    }

    public function getInitialQuickActions(): array
    {
        return [
            ['label' => 'Find a Crystal', 'action' => 'quick_action', 'params' => ['key' => 'find_crystal'], 'primary' => true],
            ['label' => 'Explore Products', 'action' => 'quick_action', 'params' => ['key' => 'explore_products']],
            ['label' => 'Book Consultation', 'action' => 'quick_action', 'params' => ['key' => 'book_consultation']],
            ['label' => 'Track My Order', 'action' => 'quick_action', 'params' => ['key' => 'track_order']],
            ['label' => 'Find a Gift', 'action' => 'quick_action', 'params' => ['key' => 'find_gift']],
            ['label' => 'Shipping & Returns', 'action' => 'quick_action', 'params' => ['key' => 'shipping_returns']],
            ['label' => 'Talk to Support', 'action' => 'quick_action', 'params' => ['key' => 'talk_support']],
        ];
    }

    public function processMessage(ChatbotConversation $conversation, string $rawInput, ?User $user = null): array
    {
        $parsed = $this->normalizer->normalize($rawInput);
        $normalized = $parsed['normalized'];

        $customerMessage = ChatbotMessage::create([
            'conversation_id' => $conversation->id,
            'sender' => 'customer',
            'message_type' => 'text',
            'raw_text' => $parsed['raw'],
            'normalized_text' => $normalized,
        ]);

        if ($normalized === '') {
            return $this->finalizeBotReply($conversation, $customerMessage, null, 'unknown', 0.0, [
                'text' => 'Please type a message or choose one of the quick options below.',
                'quick_replies' => $this->getInitialQuickActions(),
            ], true);
        }

        // Global cancel / reset / menu override
        if ($this->isResetOverride($normalized)) {
            $this->stateService->resetConversation($conversation);

            return $this->finalizeBotReply($conversation, $customerMessage, null, 'greeting', 3.0, [
                'text' => 'Conversation reset. How may I assist you with Crystal ऊर्जा crystals, gifting, orders, or consultations?',
                'quick_replies' => $this->getInitialQuickActions(),
            ], false);
        }

        // Check active multi-turn conversation step before generic detection
        if ($conversation->current_step !== null) {
            $detectedOverride = $this->detector->detect($parsed);
            $overrideSlug = $detectedOverride['intent_slug'];

            if (in_array($overrideSlug, ['contact_support', 'consultation_booking', 'order_tracking'], true)
                && $overrideSlug !== $conversation->current_intent
                && $detectedOverride['score'] >= 2.0) {
                $this->stateService->clearFlowState($conversation);
            } else {
                $stepResponse = $this->handleActiveStep($conversation, $parsed, $user);
                if ($stepResponse !== null) {
                    $intentModel = ChatbotIntent::where('slug', $conversation->current_intent ?? 'unknown')->first();

                    return $this->finalizeBotReply(
                        $conversation,
                        $customerMessage,
                        $intentModel,
                        (string) ($conversation->current_intent ?? 'state_step'),
                        2.5,
                        $stepResponse,
                        false
                    );
                }
            }
        }

        $detection = $this->detector->detect($parsed);
        $intent = $detection['intent'];
        $intentSlug = $detection['intent_slug'];
        $score = (float) $detection['score'];

        // Secondary FAQ keyword check before marking message unanswered
        if ($intentSlug === 'unknown') {
            $faqReply = $this->matchFaqByText($parsed['tokens'], $normalized);
            if ($faqReply !== null) {
                return $this->finalizeBotReply($conversation, $customerMessage, null, 'faq_match', 1.5, $faqReply, false);
            }
        }

        $isUnanswered = $intentSlug === 'unknown';
        $reply = $this->dispatchIntent($conversation, $intentSlug, $intent, $parsed, $user);

        return $this->finalizeBotReply($conversation, $customerMessage, $intent, $intentSlug, $score, $reply, $isUnanswered);
    }

    public function processAction(ChatbotConversation $conversation, string $action, array $params = [], ?User $user = null): array
    {
        $customerMessage = ChatbotMessage::create([
            'conversation_id' => $conversation->id,
            'sender' => 'customer',
            'message_type' => 'action',
            'raw_text' => trim((string) ($params['label'] ?? $action)),
            'normalized_text' => strtolower($action),
            'payload' => ['action' => $action, 'params' => $params],
        ]);

        if ($action === 'reset_menu') {
            $this->stateService->resetConversation($conversation);

            return $this->finalizeBotReply($conversation, $customerMessage, null, 'greeting', 3.0, [
                'text' => 'Namaste! Welcome to Crystal ऊर्जा Assistant. Choose a quick option or type your question below:',
                'quick_replies' => $this->getInitialQuickActions(),
            ], false);
        }

        if ($action === 'add_to_cart') {
            $productId = (int) ($params['product_id'] ?? 0);
            $variantId = isset($params['product_variant_id']) && $params['product_variant_id'] !== '' ? (int) $params['product_variant_id'] : null;
            $qty = max(1, min(20, (int) ($params['quantity'] ?? 1)));

            $reply = $this->executeAddToCart($productId, $variantId, $qty);

            return $this->finalizeBotReply($conversation, $customerMessage, null, 'add_to_cart', 3.0, $reply, false);
        }

        if ($action === 'select_intention') {
            $slug = trim((string) ($params['slug'] ?? ''));
            $reply = $this->buildIntentionRecommendations($conversation, $slug, isset($params['budget_max']) ? (float) $params['budget_max'] : null);

            return $this->finalizeBotReply($conversation, $customerMessage, null, 'product_recommendation', 3.0, $reply, false);
        }

        if ($action === 'gift_recipient') {
            $recipient = trim((string) ($params['recipient'] ?? 'anyone'));
            $this->stateService->setStep($conversation, 'gift_finder', 'gift_finder.awaiting_budget', array_merge($conversation->state ?? [], [
                'recipient' => $recipient,
            ]));

            return $this->finalizeBotReply($conversation, $customerMessage, null, 'gift_finder', 3.0, [
                'text' => 'Lovely choice! What budget range would you prefer for this gift?',
                'quick_replies' => [
                    ['label' => 'Under ₹1,000', 'action' => 'gift_budget', 'params' => ['budget' => 1000], 'primary' => true],
                    ['label' => 'Under ₹1,500', 'action' => 'gift_budget', 'params' => ['budget' => 1500]],
                    ['label' => 'Under ₹2,000', 'action' => 'gift_budget', 'params' => ['budget' => 2000]],
                    ['label' => 'Any Budget', 'action' => 'gift_budget', 'params' => ['budget' => 0]],
                ],
            ], false);
        }

        if ($action === 'gift_budget') {
            $budget = isset($params['budget']) && (float) $params['budget'] > 0 ? (float) $params['budget'] : null;
            $recipient = (string) ($conversation->state['recipient'] ?? 'anyone');
            $this->stateService->clearFlowState($conversation);
            $reply = $this->buildGiftRecommendations($conversation, $recipient, $budget);

            return $this->finalizeBotReply($conversation, $customerMessage, null, 'gift_finder', 3.0, $reply, false);
        }

        if ($action === 'select_date') {
            $date = trim((string) ($params['date'] ?? ''));
            $reply = $this->buildSlotsResponseForDate($conversation, $date);

            return $this->finalizeBotReply($conversation, $customerMessage, null, 'consultation_booking', 3.0, $reply, false);
        }

        if ($action === 'quick_action') {
            $key = trim((string) ($params['key'] ?? ''));
            $reply = match ($key) {
                'find_crystal' => $this->startCrystalFinder($conversation),
                'explore_products' => $this->exploreCatalogProducts($conversation),
                'book_consultation' => $this->startBookingFlow($conversation),
                'track_order' => $this->startOrderTrackingFlow($conversation, $user),
                'find_gift' => $this->startGiftFinderFlow($conversation),
                'shipping_returns' => $this->handleShippingPolicy(),
                'talk_support' => $this->handleContactSupport(),
                default => [
                    'text' => 'Please select one of the options below or type your question.',
                    'quick_replies' => $this->getInitialQuickActions(),
                ],
            };

            return $this->finalizeBotReply($conversation, $customerMessage, null, $key ?: 'quick_action', 3.0, $reply, false);
        }

        return $this->finalizeBotReply($conversation, $customerMessage, null, 'unknown', 0.0, [
            'text' => 'Sorry, that action is not recognized. Here are our main options:',
            'quick_replies' => $this->getInitialQuickActions(),
        ], false);
    }

    private function handleActiveStep(ChatbotConversation $conversation, array $parsed, ?User $user): ?array
    {
        $step = (string) $conversation->current_step;
        $state = $conversation->state ?? [];
        $entities = $parsed['entities'];
        $normalized = $parsed['normalized'];

        if ($step === 'gift_finder.awaiting_recipient') {
            $recipient = $this->inferGiftRecipient($normalized) ?: 'anyone';
            $budget = $entities['budget_max'];
            if ($budget !== null) {
                $this->stateService->clearFlowState($conversation);

                return $this->buildGiftRecommendations($conversation, $recipient, $budget);
            }

            $this->stateService->setStep($conversation, 'gift_finder', 'gift_finder.awaiting_budget', array_merge($state, [
                'recipient' => $recipient,
            ]));

            return [
                'text' => 'Got it! What is your preferred budget?',
                'quick_replies' => [
                    ['label' => 'Under ₹1,000', 'action' => 'gift_budget', 'params' => ['budget' => 1000], 'primary' => true],
                    ['label' => 'Under ₹1,500', 'action' => 'gift_budget', 'params' => ['budget' => 1500]],
                    ['label' => 'Under ₹2,000', 'action' => 'gift_budget', 'params' => ['budget' => 2000]],
                    ['label' => 'Any Budget', 'action' => 'gift_budget', 'params' => ['budget' => 0]],
                ],
            ];
        }

        if ($step === 'gift_finder.awaiting_budget') {
            $budget = $entities['budget_max'];
            if ($budget === null && str_contains($normalized, 'any')) {
                $budget = 0.0;
            }
            if ($budget !== null) {
                $recipient = (string) ($state['recipient'] ?? 'anyone');
                $this->stateService->clearFlowState($conversation);

                return $this->buildGiftRecommendations($conversation, $recipient, $budget > 0 ? $budget : null);
            }

            return [
                'text' => 'Please enter a numeric budget (for example `2000`) or pick one of the budget buttons below:',
                'quick_replies' => [
                    ['label' => 'Under ₹1,000', 'action' => 'gift_budget', 'params' => ['budget' => 1000], 'primary' => true],
                    ['label' => 'Under ₹2,000', 'action' => 'gift_budget', 'params' => ['budget' => 2000]],
                    ['label' => 'Cancel', 'action' => 'reset_menu', 'params' => []],
                ],
            ];
        }

        if ($step === 'order_tracking.awaiting_order_number') {
            if (! empty($entities['order_number'])) {
                $orderNumber = $entities['order_number'];
                if (! empty($entities['email']) || ! empty($entities['phone'])) {
                    $contact = $entities['email'] ?? $entities['phone'];
                    $this->stateService->clearFlowState($conversation);

                    return $this->lookupOrderSecurely($orderNumber, $contact, $user);
                }

                if ($user) {
                    $owned = $this->lookupAuthenticatedOrder($orderNumber, $user);
                    if ($owned !== null) {
                        $this->stateService->clearFlowState($conversation);

                        return $owned;
                    }
                }

                $this->stateService->setStep($conversation, 'order_tracking', 'order_tracking.awaiting_contact', [
                    'order_number' => $orderNumber,
                ]);

                return [
                    'text' => "Thank you. To verify ownership of order {$orderNumber}, please enter the email address or mobile number used at checkout:",
                    'quick_replies' => [
                        ['label' => 'Cancel', 'action' => 'reset_menu', 'params' => []],
                    ],
                ];
            }

            return [
                'text' => 'Please enter your valid Crystal ऊर्जा Order Number (for example `DA-20261201-ABC123`), or type `cancel` to return to the main menu.',
                'quick_replies' => [
                    ['label' => 'Open Track Order Page', 'url' => route('order.track')],
                    ['label' => 'Cancel', 'action' => 'reset_menu', 'params' => []],
                ],
            ];
        }

        if ($step === 'order_tracking.awaiting_contact') {
            $orderNumber = (string) ($state['order_number'] ?? '');
            $contact = $entities['email'] ?? $entities['phone'] ?? trim($parsed['raw']);
            if ($orderNumber !== '' && $contact !== '') {
                $this->stateService->clearFlowState($conversation);

                return $this->lookupOrderSecurely($orderNumber, $contact, $user);
            }
        }

        if ($step === 'booking.awaiting_date') {
            if (! empty($entities['date'])) {
                return $this->buildSlotsResponseForDate($conversation, $entities['date']);
            }
        }

        if ($step === 'crystal_finder.awaiting_intention') {
            $intention = $this->matchIntentionFromText($normalized, $parsed['tokens']);
            if ($intention !== null) {
                $this->stateService->clearFlowState($conversation);

                return $this->buildIntentionRecommendations($conversation, $intention->slug, $entities['budget_max']);
            }
        }

        return null;
    }

    private function dispatchIntent(
        ChatbotConversation $conversation,
        string $slug,
        ?ChatbotIntent $intent,
        array $parsed,
        ?User $user
    ): array {
        return match ($slug) {
            'greeting' => [
                'text' => $intent?->response_template ?: 'Namaste! Welcome to Crystal ऊर्जा. How can I guide you today?',
                'quick_replies' => $this->getInitialQuickActions(),
            ],
            'thanks' => [
                'text' => $intent?->response_template ?: 'You are most welcome! Wishing you peace and positive energy.',
                'quick_replies' => $intent?->follow_up_buttons ?: $this->getInitialQuickActions(),
            ],
            'goodbye' => [
                'text' => $intent?->response_template ?: 'Namaste! Feel free to return anytime for crystal guidance or order updates.',
                'quick_replies' => [
                    ['label' => 'Start New Chat', 'action' => 'reset_menu', 'params' => []],
                ],
            ],
            'order_tracking' => $this->handleOrderTracking($conversation, $parsed, $user),
            'consultation_booking' => $this->handleConsultationBooking($conversation, $parsed),
            'consultation_info' => $this->handleConsultationInfo(),
            'add_to_cart' => $this->handleAddToCartFromChat($conversation, $parsed),
            'gift_finder' => $this->handleGiftFinder($conversation, $parsed),
            'product_comparison' => $this->handleProductComparison($parsed),
            'product_availability' => $this->handleProductLookup($conversation, $parsed, 'availability'),
            'product_price' => $this->handleProductLookup($conversation, $parsed, 'price'),
            'product_details' => $this->handleProductLookup($conversation, $parsed, 'details'),
            'product_recommendation' => $this->handleProductRecommendation($conversation, $parsed),
            'product_search' => $this->handleProductLookup($conversation, $parsed, 'search'),
            'shipping_policy' => $this->handleShippingPolicy(),
            'return_policy' => $this->handleReturnPolicy(),
            'payment_info' => $this->handlePaymentInfo(),
            'contact_support' => $this->handleContactSupport(),
            default => [
                'text' => $intent?->response_template ?: "I couldn't find an exact match for that question. Please choose one of these options or connect with our support team:",
                'quick_replies' => $this->getInitialQuickActions(),
            ],
        };
    }

    private function startCrystalFinder(ChatbotConversation $conversation): array
    {
        $intentions = ChatbotProductIntention::active()->ordered()->get();
        $this->stateService->setStep($conversation, 'product_recommendation', 'crystal_finder.awaiting_intention', $conversation->state ?? []);

        return [
            'text' => 'Choose your spiritual goal or intention to see curated Crystal ऊर्जा crystals:',
            'quick_replies' => $intentions->map(fn (ChatbotProductIntention $i) => [
                'label' => $i->name,
                'action' => 'select_intention',
                'params' => ['slug' => $i->slug],
            ])->values()->all(),
        ];
    }

    private function exploreCatalogProducts(ChatbotConversation $conversation): array
    {
        $products = Product::active()
            ->with(['primaryImage', 'category', 'variants' => fn ($q) => $q->where('is_active', true)])
            ->orderByDesc('is_featured')
            ->orderByDesc('sales_count')
            ->take(4)
            ->get();

        $this->rememberShownProducts($conversation, $products);

        return [
            'text' => 'Here are some of our popular ethically sourced crystals and Rudraksha pieces:',
            'message_type' => 'product_cards',
            'cards' => $this->formatProductCards($products),
            'quick_replies' => [
                ['label' => 'Browse Full Shop', 'url' => route('shop'), 'primary' => true],
                ['label' => 'Find by Intention', 'action' => 'quick_action', 'params' => ['key' => 'find_crystal']],
            ],
        ];
    }

    private function handleProductRecommendation(ChatbotConversation $conversation, array $parsed): array
    {
        $matched = $this->matchIntentionFromText($parsed['normalized'], $parsed['tokens']);
        if ($matched !== null) {
            return $this->buildIntentionRecommendations($conversation, $matched->slug, $parsed['entities']['budget_max']);
        }

        return $this->startCrystalFinder($conversation);
    }

    private function buildIntentionRecommendations(ChatbotConversation $conversation, string $slug, ?float $budgetMax = null): array
    {
        $intention = ChatbotProductIntention::active()->where('slug', $slug)->first();
        if (! $intention) {
            return $this->startCrystalFinder($conversation);
        }

        $products = $intention->products()
            ->wherePivot('is_active', true)
            ->where('products.is_active', true)
            ->with(['primaryImage', 'category', 'variants' => fn ($q) => $q->where('is_active', true)])
            ->when($budgetMax !== null, fn ($q) => $q->where('products.price', '<=', $budgetMax))
            ->orderBy('chatbot_product_mappings.priority_order')
            ->take(4)
            ->get();

        if ($products->isEmpty() && $intention->linked_meaning_id) {
            $products = Product::active()
                ->with(['primaryImage', 'category', 'variants' => fn ($q) => $q->where('is_active', true)])
                ->whereHas('meanings', fn ($q) => $q->where('meanings.id', $intention->linked_meaning_id))
                ->when($budgetMax !== null, fn ($q) => $q->where('price', '<=', $budgetMax))
                ->take(4)
                ->get();
        }

        $this->stateService->clearFlowState($conversation);
        $this->rememberShownProducts($conversation, $products);

        $shopUrl = $intention->linkedMeaning
            ? route('meanings.show', $intention->linkedMeaning->slug)
            : route('shop');

        $text = $products->isNotEmpty()
            ? "For **{$intention->name}**, here are curated recommendations from our live Crystal ऊर्जा catalog:"
            : "We currently don't have products matching {$intention->name} within that filter. You can browse all crystals in our shop:";

        return [
            'text' => $text,
            'message_type' => $products->isNotEmpty() ? 'product_cards' : 'text',
            'cards' => $this->formatProductCards($products),
            'quick_replies' => [
                ['label' => "View {$intention->name}", 'url' => $shopUrl, 'primary' => true],
                ['label' => 'Other Intentions', 'action' => 'quick_action', 'params' => ['key' => 'find_crystal']],
            ],
        ];
    }

    private function handleProductLookup(ChatbotConversation $conversation, array $parsed, string $mode): array
    {
        $terms = $this->extractSearchTerms($parsed['tokens']);
        $budgetMax = $parsed['entities']['budget_max'];

        // Check crystal lore match if user asks about crystal details
        $matchedCrystal = null;
        if ($terms !== []) {
            $matchedCrystal = Crystal::active()
                ->where(function ($q) use ($terms) {
                    foreach ($terms as $term) {
                        $q->orWhere('name', 'like', "%{$term}%")
                            ->orWhere('properties', 'like', "%{$term}%")
                            ->orWhere('traditional_associations', 'like', "%{$term}%");
                    }
                })
                ->first();
        }

        $query = Product::active()->with(['primaryImage', 'category', 'variants' => fn ($q) => $q->where('is_active', true)]);

        if ($terms !== []) {
            $query->where(function ($q) use ($terms) {
                foreach ($terms as $term) {
                    $q->orWhere('name', 'like', "%{$term}%")
                        ->orWhere('short_description', 'like', "%{$term}%")
                        ->orWhere('material', 'like', "%{$term}%")
                        ->orWhere('color', 'like', "%{$term}%")
                        ->orWhereHas('category', fn ($cq) => $cq->where('name', 'like', "%{$term}%"))
                        ->orWhereHas('crystals', fn ($cr) => $cr->where('name', 'like', "%{$term}%"));
                }
            });
        }

        if ($budgetMax !== null) {
            $query->where('price', '<=', $budgetMax);
        }

        if ($mode === 'availability') {
            $query->orderByDesc('stock_quantity');
        } else {
            $query->orderByDesc('is_featured')->orderBy('price');
        }

        $products = $query->take(4)->get();
        $this->rememberShownProducts($conversation, $products);

        $prefix = '';
        if ($matchedCrystal && $mode === 'details') {
            $facts = array_filter([
                $matchedCrystal->chakra ? "Chakra: {$matchedCrystal->chakra}" : null,
                $matchedCrystal->element ? "Element: {$matchedCrystal->element}" : null,
                $matchedCrystal->planet_association ? "Planet: {$matchedCrystal->planet_association}" : null,
                $matchedCrystal->origin ? "Origin: {$matchedCrystal->origin}" : null,
            ]);
            $factStr = $facts !== [] ? ' (' . implode(' • ', $facts) . ')' : '';
            $prefix = "{$matchedCrystal->name}{$factStr}. {$matchedCrystal->short_description}\n\n";
        }

        if ($products->isEmpty()) {
            return [
                'text' => trim($prefix . 'No active products matched that exact query. Try browsing our shop or choosing an intention:'),
                'quick_replies' => [
                    ['label' => 'Browse Shop', 'url' => route('shop'), 'primary' => true],
                    ['label' => 'Find a Crystal', 'action' => 'quick_action', 'params' => ['key' => 'find_crystal']],
                ],
            ];
        }

        $headline = match ($mode) {
            'price' => 'Here is live pricing from our catalog:',
            'availability' => 'Here is real-time stock availability:',
            'details' => $prefix !== '' ? $prefix . 'Matching products:' : 'Here are matching product details:',
            default => 'Here are matching products from Crystal ऊर्जा:',
        };

        return [
            'text' => $headline,
            'message_type' => 'product_cards',
            'cards' => $this->formatProductCards($products),
            'quick_replies' => [
                ['label' => 'Open Shop Filter', 'url' => route('shop', array_filter(['q' => implode(' ', $terms), 'max_price' => $budgetMax]))],
                ['label' => 'Book Consultation', 'action' => 'quick_action', 'params' => ['key' => 'book_consultation']],
            ],
        ];
    }

    private function handleProductComparison(array $parsed): array
    {
        $terms = $this->extractSearchTerms($parsed['tokens']);
        $crystals = collect();

        if ($terms !== []) {
            $crystals = Crystal::active()
                ->where(function ($q) use ($terms) {
                    foreach ($terms as $term) {
                        $q->orWhere('name', 'like', "%{$term}%");
                    }
                })
                ->take(2)
                ->get();
        }

        if ($crystals->count() >= 2) {
            $a = $crystals[0];
            $b = $crystals[1];
            $summary = "{$a->name} vs {$b->name}:\n"
                . "• {$a->name}: Chakra " . ($a->chakra ?: 'General') . ', Planet ' . ($a->planet_association ?: 'Universal') . ' — ' . ($a->short_description ?: '') . "\n"
                . "• {$b->name}: Chakra " . ($b->chakra ?: 'General') . ', Planet ' . ($b->planet_association ?: 'Universal') . ' — ' . ($b->short_description ?: '');

            return [
                'text' => $summary,
                'quick_replies' => [
                    ['label' => "Explore {$a->name}", 'url' => route('crystals.show', $a->slug)],
                    ['label' => "Explore {$b->name}", 'url' => route('crystals.show', $b->slug)],
                ],
            ];
        }

        return [
            'text' => 'Tell me any two crystals you want to compare (for example: "Compare Pyrite and Citrine") or view our full 30-Crystal Guide.',
            'quick_replies' => [
                ['label' => 'View Crystal Guide', 'url' => route('crystals.index'), 'primary' => true],
            ],
        ];
    }

    private function handleAddToCartFromChat(ChatbotConversation $conversation, array $parsed): array
    {
        $lastIds = $conversation->state['last_product_ids'] ?? [];
        if (count($lastIds) === 1) {
            return $this->executeAddToCart((int) $lastIds[0], null, 1);
        }

        $terms = $this->extractSearchTerms($parsed['tokens']);
        if ($terms !== []) {
            $product = Product::active()
                ->where(function ($q) use ($terms) {
                    foreach ($terms as $term) {
                        $q->orWhere('name', 'like', "%{$term}%");
                    }
                })
                ->first();

            if ($product) {
                return $this->executeAddToCart($product->id, null, 1);
            }
        }

        return [
            'text' => 'Please search or pick a product card first, then tap "Add to Bag" on the product you want.',
            'quick_replies' => [
                ['label' => 'Explore Products', 'action' => 'quick_action', 'params' => ['key' => 'explore_products'], 'primary' => true],
            ],
        ];
    }

    private function executeAddToCart(int $productId, ?int $variantId, int $quantity): array
    {
        if ($productId <= 0) {
            return [
                'text' => 'Please choose a valid product to add to your bag.',
                'quick_replies' => $this->getInitialQuickActions(),
            ];
        }

        try {
            $cartItem = $this->cartService->addItem($productId, $variantId, $quantity);
            $summary = $this->cartService->getSummary();

            return [
                'text' => "Added **{$cartItem->product->name}** to your Sacred Bag (Bag items: {$summary['item_count']}).",
                'cart_updated' => true,
                'item_count' => $summary['item_count'],
                'subtotal' => $summary['subtotal'],
                'quick_replies' => [
                    ['label' => 'View Cart', 'url' => route('cart.index'), 'primary' => true],
                    ['label' => 'Proceed to Checkout', 'url' => route('checkout.index')],
                ],
            ];
        } catch (ValidationException $e) {
            $errors = $e->errors();
            $firstMessage = collect($errors)->flatten()->first() ?? 'Unable to add item due to stock limits.';

            return [
                'text' => $firstMessage,
                'quick_replies' => [
                    ['label' => 'View Cart', 'url' => route('cart.index')],
                ],
            ];
        }
    }

    private function startGiftFinderFlow(ChatbotConversation $conversation): array
    {
        $this->stateService->setStep($conversation, 'gift_finder', 'gift_finder.awaiting_recipient', $conversation->state ?? []);

        return [
            'text' => 'Who is this spiritual gift for?',
            'quick_replies' => [
                ['label' => 'For Her (Mother / Wife / Sister)', 'action' => 'gift_recipient', 'params' => ['recipient' => 'for_her'], 'primary' => true],
                ['label' => 'For Him (Father / Husband / Brother)', 'action' => 'gift_recipient', 'params' => ['recipient' => 'for_him']],
                ['label' => 'Birthday / Anniversary', 'action' => 'gift_recipient', 'params' => ['recipient' => 'celebration']],
                ['label' => 'Corporate / Festive', 'action' => 'gift_recipient', 'params' => ['recipient' => 'corporate']],
            ],
        ];
    }

    private function handleGiftFinder(ChatbotConversation $conversation, array $parsed): array
    {
        $recipient = $this->inferGiftRecipient($parsed['normalized']);
        $budget = $parsed['entities']['budget_max'];

        if ($recipient !== null && $budget !== null) {
            $this->stateService->clearFlowState($conversation);

            return $this->buildGiftRecommendations($conversation, $recipient, $budget);
        }

        if ($budget !== null) {
            $this->stateService->clearFlowState($conversation);

            return $this->buildGiftRecommendations($conversation, 'anyone', $budget);
        }

        if ($recipient !== null) {
            $this->stateService->setStep($conversation, 'gift_finder', 'gift_finder.awaiting_budget', [
                'recipient' => $recipient,
            ]);

            return [
                'text' => 'Great! What is your budget for the gift?',
                'quick_replies' => [
                    ['label' => 'Under ₹1,000', 'action' => 'gift_budget', 'params' => ['budget' => 1000], 'primary' => true],
                    ['label' => 'Under ₹1,500', 'action' => 'gift_budget', 'params' => ['budget' => 1500]],
                    ['label' => 'Under ₹2,000', 'action' => 'gift_budget', 'params' => ['budget' => 2000]],
                    ['label' => 'Any Budget', 'action' => 'gift_budget', 'params' => ['budget' => 0]],
                ],
            ];
        }

        return $this->startGiftFinderFlow($conversation);
    }

    private function buildGiftRecommendations(ChatbotConversation $conversation, string $recipient, ?float $budget): array
    {
        $giftingSlug = match ($recipient) {
            'for_her' => 'gifts-for-her',
            'for_him' => 'gifts-for-him',
            'celebration' => 'birthday-anniversary',
            'corporate' => 'corporate-gifts',
            default => null,
        };

        $query = Product::active()->with(['primaryImage', 'category', 'variants' => fn ($q) => $q->where('is_active', true)]);

        if ($giftingSlug) {
            $hasTagged = Product::active()
                ->whereHas('giftingCategories', fn ($q) => $q->where('slug', $giftingSlug))
                ->when($budget !== null, fn ($q) => $q->where('price', '<=', $budget))
                ->exists();

            if ($hasTagged) {
                $query->whereHas('giftingCategories', fn ($q) => $q->where('slug', $giftingSlug));
            }
        }

        if ($budget !== null) {
            $query->where('price', '<=', $budget);
        }

        $products = $query->orderByDesc('is_featured')->orderBy('price')->take(4)->get();
        $this->rememberShownProducts($conversation, $products);

        $budgetLabel = $budget !== null ? ' under ₹' . number_format($budget, 0) : '';

        return [
            'text' => $products->isNotEmpty()
                ? "Here are thoughtful Crystal ऊर्जा gift picks{$budgetLabel}:"
                : "No gift items matched{$budgetLabel}. Explore our full gifting collection:",
            'message_type' => $products->isNotEmpty() ? 'product_cards' : 'text',
            'cards' => $this->formatProductCards($products),
            'quick_replies' => [
                ['label' => 'Browse Gifting Page', 'url' => route('gifting.index'), 'primary' => true],
                ['label' => 'Search Another Budget', 'action' => 'quick_action', 'params' => ['key' => 'find_gift']],
            ],
        ];
    }

    private function handleConsultationInfo(): array
    {
        $duration = (int) config('divine.consultation_duration', 40);
        $price = (float) config('divine.consultation_price', 1100);
        $crystalDuration = (int) config('divine.crystal_consultation_duration', 10);
        $crystalPrice = (float) config('divine.crystal_consultation_price', 250);
        $practices = implode(', ', array_column(BookingController::PRACTICES, 'key'));

        return [
            'text' => "One-on-one consultations are {$duration} minutes (₹" . number_format($price, 0) . "), and quick Crystal Consultations are {$crystalDuration} minutes (₹" . number_format($crystalPrice, 0) . "). Practices covered: {$practices}.",
            'quick_replies' => [
                ['label' => 'Check Available Slots', 'action' => 'quick_action', 'params' => ['key' => 'book_consultation'], 'primary' => true],
                ['label' => 'Open Booking Page', 'url' => route('booking.create')],
            ],
        ];
    }

    private function startBookingFlow(ChatbotConversation $conversation): array
    {
        $this->stateService->setStep($conversation, 'consultation_booking', 'booking.awaiting_date', $conversation->state ?? []);

        $dates = Schema::hasTable('consultation_slots')
            ? ConsultationSlot::available()
                ->whereDate('slot_date', '>=', now()->format('Y-m-d'))
                ->select('slot_date')
                ->distinct()
                ->orderBy('slot_date')
                ->take(4)
                ->pluck('slot_date')
                ->map(fn ($d) => \Carbon\Carbon::parse($d))
            : collect();

        $buttons = $dates->map(fn ($d) => [
            'label' => $d->format('d M Y'),
            'action' => 'select_date',
            'params' => ['date' => $d->format('Y-m-d')],
        ])->values()->all();

        $buttons[] = ['label' => 'Open Full Booking Page', 'url' => route('booking.create'), 'primary' => true];

        return [
            'text' => 'Select an available date (e.g. "15 December" or tap a date below) to view open slots — 40-min Consultation (₹' . number_format((float) config('divine.consultation_price', 1100), 0) . ') or 10-min Crystal Consultation (₹' . number_format((float) config('divine.crystal_consultation_price', 250), 0) . '):',
            'message_type' => 'slot_picker',
            'quick_replies' => $buttons,
        ];
    }

    private function handleConsultationBooking(ChatbotConversation $conversation, array $parsed): array
    {
        if (! empty($parsed['entities']['date'])) {
            return $this->buildSlotsResponseForDate($conversation, $parsed['entities']['date']);
        }

        return $this->startBookingFlow($conversation);
    }

    private function buildSlotsResponseForDate(ChatbotConversation $conversation, string $date): array
    {
        if (! preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            return $this->startBookingFlow($conversation);
        }

        $slots = Schema::hasTable('consultation_slots')
            ? ConsultationSlot::active()->whereDate('slot_date', $date)->orderBy('id')->get()
            : collect();

        $this->stateService->clearFlowState($conversation);

        $formattedDate = \Carbon\Carbon::parse($date)->format('d M Y');
        if ($slots->isEmpty()) {
            return [
                'text' => "No admin-scheduled slots are published for {$formattedDate} yet. Please pick another date or submit a request on the booking page:",
                'quick_replies' => [
                    ['label' => 'Open Booking Page', 'url' => route('booking.create'), 'primary' => true],
                    ['label' => 'Pick Another Date', 'action' => 'quick_action', 'params' => ['key' => 'book_consultation']],
                ],
            ];
        }

        $openCount = $slots->where('is_booked', false)->count();

        return [
            'text' => "{$formattedDate} has {$openCount} open slot(s) out of {$slots->count()} total:",
            'message_type' => 'slot_picker',
            'slots' => $slots->map(fn (ConsultationSlot $s) => [
                'id' => $s->id,
                'slot_date' => $s->slot_date->format('Y-m-d'),
                'start_time' => $s->start_time,
                'time_range' => $s->time_range,
                'duration_minutes' => $s->duration_minutes,
                'price' => (float) $s->price,
                'is_booked' => (bool) $s->is_booked,
            ])->values()->all(),
            'quick_replies' => [
                ['label' => 'Confirm Slot on /book', 'url' => route('booking.create'), 'primary' => true],
            ],
        ];
    }

    private function startOrderTrackingFlow(ChatbotConversation $conversation, ?User $user): array
    {
        $this->stateService->setStep($conversation, 'order_tracking', 'order_tracking.awaiting_order_number', []);

        if ($user) {
            $recentOrder = $user->orders()->latest()->first();
            if ($recentOrder) {
                return [
                    'text' => "Please enter your Order Number (e.g. `{$recentOrder->order_number}`) to check live order & courier tracking status:",
                    'quick_replies' => [
                        ['label' => 'My Orders Page', 'url' => route('account.orders'), 'primary' => true],
                    ],
                ];
            }
        }

        return [
            'text' => 'Please enter your Crystal ऊर्जा Order Number (for example `DA-20261201-XXXXXX`):',
            'quick_replies' => [
                ['label' => 'Open Track Order Page', 'url' => route('order.track')],
            ],
        ];
    }

    private function handleOrderTracking(ChatbotConversation $conversation, array $parsed, ?User $user): array
    {
        $orderNumber = $parsed['entities']['order_number'];
        $contact = $parsed['entities']['email'] ?? $parsed['entities']['phone'];

        if ($orderNumber === null) {
            return $this->startOrderTrackingFlow($conversation, $user);
        }

        if ($user) {
            $owned = $this->lookupAuthenticatedOrder($orderNumber, $user);
            if ($owned !== null) {
                $this->stateService->clearFlowState($conversation);

                return $owned;
            }
        }

        if ($contact !== null) {
            $this->stateService->clearFlowState($conversation);

            return $this->lookupOrderSecurely($orderNumber, $contact, $user);
        }

        // Strict verification: never look up or expose order status by order_number alone
        $this->stateService->setStep($conversation, 'order_tracking', 'order_tracking.awaiting_contact', [
            'order_number' => $orderNumber,
        ]);

        return [
            'text' => "For privacy protection, please confirm the email address or mobile number placed on order {$orderNumber}:",
            'quick_replies' => [
                ['label' => 'Cancel', 'action' => 'reset_menu', 'params' => []],
            ],
        ];
    }

    private function lookupAuthenticatedOrder(string $orderNumber, User $user): ?array
    {
        $order = $user->orders()->with(['payment', 'items'])->where('order_number', strtoupper($orderNumber))->first();
        if (! $order) {
            return null;
        }

        return $this->formatOrderResponse($order);
    }

    private function lookupOrderSecurely(string $orderNumber, string $contact, ?User $user): array
    {
        $cleanContact = trim($contact);
        $order = Order::with(['payment', 'items'])
            ->where('order_number', strtoupper(trim($orderNumber)))
            ->where(function ($q) use ($cleanContact, $user) {
                $q->where('customer_email', strtolower($cleanContact))
                    ->orWhere('customer_phone', $cleanContact);
                if ($user) {
                    $q->orWhere('user_id', $user->id);
                }
            })
            ->first();

        if (! $order) {
            return [
                'text' => 'We could not find an order matching both that Order Number and contact email/phone. Please verify your details or check the Track Order page.',
                'quick_replies' => [
                    ['label' => 'Try Again', 'action' => 'quick_action', 'params' => ['key' => 'track_order'], 'primary' => true],
                    ['label' => 'Track Order Page', 'url' => route('order.track')],
                ],
            ];
        }

        return $this->formatOrderResponse($order);
    }

    private function formatOrderResponse(Order $order): array
    {
        $paymentStatus = ucfirst($order->payment?->status ?? 'pending');
        $courierLine = $order->tracking_number
            ? "\nCourier: " . ($order->courier_name ?: 'Standard Courier') . " • Tracking ID: {$order->tracking_number}"
            : "\nCourier tracking will appear once your parcel is dispatched.";

        return [
            'text' => "Order **{$order->order_number}**\nStatus: " . ucfirst($order->status)
                . " • Payment: {$paymentStatus}"
                . " • Total: ₹" . number_format((float) $order->grand_total, 2)
                . $courierLine,
            'message_type' => 'order_card',
            'order' => [
                'order_number' => $order->order_number,
                'status' => $order->status,
                'payment_status' => $order->payment?->status ?? 'pending',
                'courier_name' => $order->courier_name,
                'tracking_number' => $order->tracking_number,
                'grand_total' => (float) $order->grand_total,
            ],
            'quick_replies' => [
                ['label' => 'Full Tracking Details', 'url' => route('order.track', ['token' => $order->tracking_token]), 'primary' => true],
            ],
        ];
    }

    private function handleShippingPolicy(): array
    {
        $faq = ChatbotFaq::active()->where('slug', 'shipping-policy')->first();
        $methods = Schema::hasTable('shipping_methods')
            ? ShippingMethod::where('is_active', true)->orderBy('sort_order')->get()
            : collect();

        if ($methods->isNotEmpty()) {
            $details = $methods->map(function (ShippingMethod $m) {
                $free = $m->free_above_amount ? ' (Free above ₹' . number_format((float) $m->free_above_amount, 0) . ')' : '';

                return "• {$m->name}: " . ($m->estimated_days ?: 'Standard transit') . ' — ₹' . number_format((float) $m->cost, 0) . $free;
            })->implode("\n");

            $answer = ($faq?->answer ? $faq->answer . "\n\n" : '') . $details;
        } else {
            $page = Page::where('slug', 'shipping-policy')->where('is_active', true)->first();
            $answer = $faq?->answer ?: trim(strip_tags((string) ($page?->content ?? 'Orders are typically dispatched within 24–48 business hours.')));
        }

        return [
            'text' => $answer,
            'message_type' => 'faq',
            'quick_replies' => [
                ['label' => 'Shipping Policy Page', 'url' => route('pages.shipping'), 'primary' => true],
                ['label' => 'Return Policy', 'url' => route('pages.returns')],
            ],
        ];
    }

    private function handleReturnPolicy(): array
    {
        $faq = ChatbotFaq::active()->where('slug', 'return-policy')->first();
        $page = Page::where('slug', 'return-and-refund-policy')->where('is_active', true)->first();
        $answer = $faq?->answer ?: trim(strip_tags((string) ($page?->content ?? 'Eligible unused items in original packaging may be returned within 7 days of delivery.')));

        return [
            'text' => $answer,
            'message_type' => 'faq',
            'quick_replies' => [
                ['label' => 'Return & Refund Policy', 'url' => route('pages.returns'), 'primary' => true],
                ['label' => 'Track / Cancel Order', 'url' => route('order.track')],
            ],
        ];
    }

    private function handlePaymentInfo(): array
    {
        $upi = Setting::getValue('manual_upi_id', 'divineastrology@upi');
        $faq = ChatbotFaq::active()->where('slug', 'payment-methods')->first();
        $answer = $faq?->answer ?: "We accept **Manual UPI** (UPI ID: `{$upi}`) and **Bank Transfer**. Cash on Delivery (COD) is currently not available.";

        return [
            'text' => $answer,
            'message_type' => 'faq',
            'quick_replies' => [
                ['label' => 'Go to Checkout', 'url' => route('checkout.index'), 'primary' => true],
                ['label' => 'Talk to Support', 'action' => 'quick_action', 'params' => ['key' => 'talk_support']],
            ],
        ];
    }

    private function handleContactSupport(): array
    {
        $phone = Setting::getValue('support_phone', config('divine.whatsapp_display', '+91 95753 70343'));
        $email = Setting::getValue('support_email', 'care@divineastrology.com');
        $waDigits = config('divine.whatsapp_number', '919575370343');

        return [
            'text' => "Our Crystal ऊर्जा support team is happy to assist you directly:\n• WhatsApp / Phone: {$phone}\n• Email: {$email}",
            'quick_replies' => [
                ['label' => 'Chat on WhatsApp', 'url' => "https://wa.me/{$waDigits}?text=" . urlencode('Namaste Crystal ऊर्जा, I need assistance.'), 'external' => true, 'primary' => true],
                ['label' => 'Contact Us Page', 'url' => route('contact')],
            ],
        ];
    }

    private function matchFaqByText(array $tokens, string $normalized): ?array
    {
        if (! Schema::hasTable('chatbot_faqs') || $tokens === []) {
            return null;
        }

        $faqs = ChatbotFaq::active()->ordered()->get();
        $bestFaq = null;
        $bestHits = 0;

        foreach ($faqs as $faq) {
            $kwList = array_filter(array_map('trim', explode(',', mb_strtolower((string) $faq->keywords, 'UTF-8'))));
            $hits = 0;
            foreach ($kwList as $kw) {
                if ($kw !== '' && str_contains($normalized, $kw)) {
                    $hits++;
                }
            }
            if ($hits > $bestHits) {
                $bestHits = $hits;
                $bestFaq = $faq;
            }
        }

        if ($bestFaq === null || $bestHits === 0) {
            return null;
        }

        $bestFaq->increment('hit_count');

        $buttons = [];
        if ($bestFaq->linked_page_slug) {
            $buttons[] = ['label' => $bestFaq->action_label ?: 'Read More', 'url' => url('/' . ltrim($bestFaq->linked_page_slug, '/')), 'primary' => true];
        }
        $buttons[] = ['label' => 'Main Menu', 'action' => 'reset_menu', 'params' => []];

        return [
            'text' => $bestFaq->answer,
            'message_type' => 'faq',
            'quick_replies' => $buttons,
        ];
    }

    private function matchIntentionFromText(string $normalized, array $tokens): ?ChatbotProductIntention
    {
        if (! Schema::hasTable('chatbot_product_intentions')) {
            return null;
        }

        $intentions = ChatbotProductIntention::active()->ordered()->get();
        $best = null;
        $bestScore = 0;

        foreach ($intentions as $intention) {
            $score = 0;
            if (str_contains($normalized, mb_strtolower($intention->name, 'UTF-8'))) {
                $score += 3;
            }
            $keywords = array_filter(array_map('trim', explode(',', mb_strtolower((string) $intention->keywords, 'UTF-8'))));
            foreach ($keywords as $kw) {
                if ($kw !== '' && str_contains($normalized, $kw)) {
                    $score += 2;
                }
            }
            if ($score > $bestScore) {
                $bestScore = $score;
                $best = $intention;
            }
        }

        return $bestScore > 0 ? $best : null;
    }

    private function inferGiftRecipient(string $normalized): ?string
    {
        return match (true) {
            (bool) preg_match('/\b(her|mother|mom|maa|wife|sister|girlfriend|bride|female|woman)\b/u', $normalized) => 'for_her',
            (bool) preg_match('/\b(him|father|dad|husband|brother|boyfriend|groom|male|man)\b/u', $normalized) => 'for_him',
            (bool) preg_match('/\b(birthday|anniversary|wedding|milestone)\b/u', $normalized) => 'celebration',
            (bool) preg_match('/\b(corporate|office|boss|colleague|festive|diwali|team|bulk)\b/u', $normalized) => 'corporate',
            (bool) preg_match('/\b(anyone|friend|general|any)\b/u', $normalized) => 'anyone',
            default => null,
        };
    }

    private function extractSearchTerms(array $tokens): array
    {
        $terms = [];
        foreach ($tokens as $token) {
            if (mb_strlen($token, 'UTF-8') < 2 || is_numeric($token)) {
                continue;
            }
            if (in_array($token, self::SEARCH_STOP_WORDS, true)) {
                continue;
            }
            $terms[] = $token;
        }

        return array_values(array_unique(array_slice($terms, 0, 5)));
    }

    private function formatProductCards(Collection $products): array
    {
        return $products->map(function (Product $product) {
            $activeVariants = $product->variants->where('is_active', true)->values();
            $minPrice = $activeVariants->isNotEmpty() ? (float) $activeVariants->min('price') : (float) $product->price;
            $inStock = $activeVariants->isNotEmpty()
                ? $activeVariants->sum('stock_quantity') > 0
                : $product->stock_quantity > 0;

            return [
                'id' => $product->id,
                'name' => $product->name,
                'slug' => $product->slug,
                'category' => $product->category?->name,
                'price' => $minPrice,
                'stock_quantity' => $activeVariants->isNotEmpty() ? (int) $activeVariants->sum('stock_quantity') : (int) $product->stock_quantity,
                'in_stock' => $inStock || ! $product->track_inventory,
                'image' => $product->primaryImage?->url ?: ProductImage::resolveUrl('images/newlogo.png'),
                'url' => route('product.show', $product->slug),
                'default_variant_id' => $activeVariants->first()?->id,
            ];
        })->values()->all();
    }

    private function rememberShownProducts(ChatbotConversation $conversation, Collection $products): void
    {
        if ($products->isEmpty()) {
            return;
        }

        $this->stateService->updateStateOnly($conversation, [
            'last_product_ids' => $products->pluck('id')->values()->all(),
        ]);
    }

    private function isResetOverride(string $normalized): bool
    {
        return in_array($normalized, ['cancel', 'reset', 'menu', 'main menu', 'start over', 'stop', 'restart'], true);
    }

    private function finalizeBotReply(
        ChatbotConversation $conversation,
        ChatbotMessage $customerMessage,
        ?ChatbotIntent $intent,
        string $intentSlug,
        float $score,
        array $reply,
        bool $isUnanswered
    ): array {
        $customerMessage->update([
            'matched_intent_id' => $intent?->id,
            'matched_intent_slug' => $intentSlug,
            'confidence_score' => $score,
            'is_unanswered' => $isUnanswered,
        ]);

        $messageType = $reply['message_type'] ?? 'text';
        $payload = array_filter([
            'cards' => $reply['cards'] ?? null,
            'quick_replies' => $reply['quick_replies'] ?? null,
            'slots' => $reply['slots'] ?? null,
            'order' => $reply['order'] ?? null,
            'cart_updated' => $reply['cart_updated'] ?? null,
        ], fn ($v) => $v !== null);

        $botMessage = ChatbotMessage::create([
            'conversation_id' => $conversation->id,
            'sender' => 'bot',
            'message_type' => $messageType,
            'raw_text' => (string) ($reply['text'] ?? ''),
            'matched_intent_id' => $intent?->id,
            'matched_intent_slug' => $intentSlug,
            'confidence_score' => $score,
            'payload' => $payload,
        ]);

        return [
            'ok' => true,
            'conversation_token' => $conversation->conversation_token,
            'message_id' => $botMessage->id,
            'intent' => $intentSlug,
            'confidence_score' => $score,
            'message_type' => $messageType,
            'text' => (string) ($reply['text'] ?? ''),
            'cards' => $reply['cards'] ?? [],
            'slots' => $reply['slots'] ?? [],
            'order' => $reply['order'] ?? null,
            'quick_replies' => $reply['quick_replies'] ?? [],
            'cart_updated' => (bool) ($reply['cart_updated'] ?? false),
            'state' => [
                'current_intent' => $conversation->fresh()->current_intent,
                'current_step' => $conversation->fresh()->current_step,
            ],
        ];
    }
}
