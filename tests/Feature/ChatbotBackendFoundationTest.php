<?php

namespace Tests\Feature;

use App\Models\ChatbotConversation;
use App\Models\ChatbotFaq;
use App\Models\ChatbotIntent;
use App\Models\ChatbotIntentKeyword;
use App\Models\ChatbotMessage;
use App\Models\ChatbotProductIntention;
use App\Models\ChatbotProductMapping;
use App\Models\ConsultationSlot;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use App\Services\Chatbot\InputNormalizerService;
use App\Services\Chatbot\IntentDetectorService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Tests\TestCase;

class ChatbotBackendFoundationTest extends TestCase
{
    use RefreshDatabase;

    public function test_chatbot_tables_exist_and_seeder_is_idempotent(): void
    {
        foreach ([
            'chatbot_conversations',
            'chatbot_messages',
            'chatbot_intents',
            'chatbot_intent_keywords',
            'chatbot_faqs',
            'chatbot_product_intentions',
            'chatbot_product_mappings',
        ] as $table) {
            $this->assertTrue(Schema::hasTable($table), "Missing chatbot table: {$table}");
        }

        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(19, ChatbotIntent::count());
        $this->assertSame(8, ChatbotProductIntention::count());
        $this->assertGreaterThanOrEqual(5, ChatbotFaq::count());

        $abundance = ChatbotProductIntention::with('products')->where('slug', 'growth-abundance')->firstOrFail();
        $this->assertTrue($abundance->products->isNotEmpty());

        // Enforce unique constraint on (intention_id, product_id)
        $firstProduct = $abundance->products->first();
        $this->expectException(QueryException::class);
        ChatbotProductMapping::create([
            'intention_id' => $abundance->id,
            'product_id' => $firstProduct->id,
            'priority_order' => 99,
        ]);
    }

    public function test_input_normalizer_handles_punctuation_xss_budgets_order_numbers_and_max_length(): void
    {
        $normalizer = new InputNormalizerService();

        $res = $normalizer->normalize("  <b>Hello!!</b>  Need GIFT under ₹2,000 for DA-20261207-ABC123?? Email: Test@Example.COM  ");
        $this->assertSame('hello need gift under rs 2000 for da-20261207-abc123 email test@example.com', $res['normalized']);
        $this->assertSame(2000.0, $res['entities']['budget_max']);
        $this->assertSame('DA-20261207-ABC123', $res['entities']['order_number']);
        $this->assertSame('test@example.com', $res['entities']['email']);

        $oversized = str_repeat('crystal ', 100);
        $capped = $normalizer->normalize($oversized);
        $this->assertLessThanOrEqual(InputNormalizerService::MAX_INPUT_LENGTH, mb_strlen($capped['cleaned'], 'UTF-8'));
    }

    public function test_english_hinglish_keywords_priority_conflicts_and_unknown_detection(): void
    {
        $this->seed(DatabaseSeeder::class);
        $normalizer = new InputNormalizerService();
        $detector = app(IntentDetectorService::class);

        // Hinglish price inquiry
        $hinglishPrice = $detector->detect($normalizer->normalize('Pyrite bracelet kitne ka hai?'));
        $this->assertSame('product_price', $hinglishPrice['intent_slug']);

        // Hinglish order inquiry
        $hinglishOrder = $detector->detect($normalizer->normalize('Mera order kaha hai?'));
        $this->assertSame('order_tracking', $hinglishOrder['intent_slug']);

        // Conflicting keywords: "Show me Pyrite bracelet price" -> product_price wins over product_search
        $priceConflict = $detector->detect($normalizer->normalize('Show me Pyrite bracelet price'));
        $this->assertSame('product_price', $priceConflict['intent_slug']);

        // Conflicting keywords: "I need a gift under 2000" -> gift_finder wins
        $giftConflict = $detector->detect($normalizer->normalize('I need a gift under 2000.'));
        $this->assertSame('gift_finder', $giftConflict['intent_slug']);

        // Unknown gibberish
        $unknown = $detector->detect($normalizer->normalize('zxqvbnm qwertyuiop'));
        $this->assertSame('unknown', $unknown['intent_slug']);
        $this->assertSame(0.0, $unknown['score']);

        // Regex rule validation: invalid admin regex must not crash detector
        $intent = ChatbotIntent::where('slug', 'product_search')->firstOrFail();
        ChatbotIntentKeyword::create([
            'intent_id' => $intent->id,
            'keyword' => '[unclosed_regex(',
            'normalized_keyword' => '[unclosed_regex(',
            'match_type' => 'regex',
            'weight' => 1.0,
            'is_active' => true,
        ]);

        $safeAfterBadRegex = $detector->detect($normalizer->normalize('Namaste'));
        $this->assertSame('greeting', $safeAfterBadRegex['intent_slug']);
    }

    public function test_conversation_creation_ownership_expiry_and_input_validation(): void
    {
        $this->seed(DatabaseSeeder::class);

        $start = $this->postJson('/chatbot/start')->assertStatus(200);
        $token = $start->json('conversation_token');
        $this->assertNotEmpty($token);

        // Send a valid message and an unknown message
        $this->postJson('/chatbot/message', [
            'conversation_token' => $token,
            'message' => 'Show me crystal bracelets.',
        ])
            ->assertStatus(200)
            ->assertJsonPath('ok', true)
            ->assertJsonPath('intent', 'product_search');

        $this->postJson('/chatbot/message', [
            'conversation_token' => $token,
            'message' => 'xyzzyx unmapped query 999',
        ])
            ->assertStatus(200)
            ->assertJsonPath('intent', 'unknown');

        $this->assertDatabaseHas('chatbot_messages', [
            'raw_text' => 'xyzzyx unmapped query 999',
            'matched_intent_slug' => 'unknown',
            'is_unanswered' => 1,
        ]);

        // Oversized & empty input rejected with 422
        $this->postJson('/chatbot/message', [
            'conversation_token' => $token,
            'message' => str_repeat('a', 501),
        ])->assertStatus(422);

        $this->postJson('/chatbot/message', [
            'conversation_token' => $token,
            'message' => '',
        ])->assertStatus(422);

        // Cross-guest session isolation: flushing session simulates a different guest browser -> 403
        $this->flushSession();
        $this->getJson('/chatbot/history?conversation_token=' . $token)->assertStatus(403);
        $this->postJson('/chatbot/message', [
            'conversation_token' => $token,
            'message' => 'Hello',
        ])->assertStatus(403);

        // Ownership isolation: authenticated user cannot read/post to another user's conversation
        $otherUser = User::create([
            'name' => 'Other Customer',
            'email' => 'other@example.com',
            'phone' => '9876543219',
            'password' => Hash::make('Secret@123'),
            'is_admin' => false,
            'is_active' => true,
        ]);

        // Force conversation to belong to a different user_id and verify 403
        $conv = ChatbotConversation::where('conversation_token', $token)->firstOrFail();
        $conv->update(['user_id' => $otherUser->id]);

        $this->getJson('/chatbot/history?conversation_token=' . $token)->assertStatus(403);
        $this->postJson('/chatbot/message', [
            'conversation_token' => $token,
            'message' => 'Hello',
        ])->assertStatus(403);

        // Owner CAN read history when authenticated
        $this->actingAs($otherUser)
            ->getJson('/chatbot/history?conversation_token=' . $token)
            ->assertStatus(200)
            ->assertJsonPath('ok', true);

        // Expired conversation blocks further messages
        $conv->update(['expires_at' => now()->subMinutes(5)]);
        $this->actingAs($otherUser)
            ->postJson('/chatbot/message', [
                'conversation_token' => $token,
                'message' => 'Hello again',
            ])
            ->assertStatus(403);
    }

    public function test_faq_lookup_multi_turn_gift_finder_slot_lookup_and_secure_order_tracking(): void
    {
        $this->seed(DatabaseSeeder::class);

        $start = $this->postJson('/chatbot/start')->assertStatus(200);
        $token = $start->json('conversation_token');

        // 1. Secondary FAQ lookup (not hitting an explicit intent keyword, matches FAQ keywords)
        $faqRes = $this->postJson('/chatbot/message', [
            'conversation_token' => $token,
            'message' => 'Are your products certified original or fake?',
        ])->assertStatus(200);
        $this->assertStringContainsString('Certificates', (string) $faqRes->json('text'));
        $this->assertSame(1, ChatbotFaq::where('slug', 'authenticity-certificates')->value('hit_count'));

        // 2. Multi-turn Gift Finder flow (recipient -> budget -> real products)
        $this->postJson('/chatbot/message', [
            'conversation_token' => $token,
            'message' => 'I want a gift.',
        ])
            ->assertStatus(200)
            ->assertJsonPath('state.current_step', 'gift_finder.awaiting_recipient');

        $this->postJson('/chatbot/message', [
            'conversation_token' => $token,
            'message' => 'My mother',
        ])
            ->assertStatus(200)
            ->assertJsonPath('state.current_step', 'gift_finder.awaiting_budget');

        $giftResult = $this->postJson('/chatbot/message', [
            'conversation_token' => $token,
            'message' => '2000',
        ])->assertStatus(200);
        $this->assertNotEmpty($giftResult->json('cards'));

        // Verify live catalog prices match DB without fabrication
        $firstCard = $giftResult->json('cards.0');
        $dbProduct = Product::findOrFail($firstCard['id']);
        $this->assertLessThanOrEqual(2000.0, (float) $firstCard['price']);
        $this->assertSame($dbProduct->name, $firstCard['name']);

        // 3. Consultation slot availability lookup by natural date
        $targetDate = now()->addDays(5)->format('Y-m-d');
        ConsultationSlot::create([
            'slot_date' => $targetDate,
            'start_time' => '11:00 AM',
            'duration_minutes' => 50,
            'price' => 1100.00,
            'is_booked' => false,
            'is_active' => true,
        ]);

        $slotRes = $this->postJson('/chatbot/message', [
            'conversation_token' => $token,
            'message' => 'Book consultation for ' . $targetDate,
        ])->assertStatus(200);
        $this->assertCount(1, $slotRes->json('slots'));
        $this->assertSame('11:00 AM', $slotRes->json('slots.0.start_time'));

        // 4. Order tracking MUST NOT expose order details by order_number alone
        $order = Order::create([
            'order_number' => 'DA-20261207-VERIFY',
            'tracking_token' => Str::random(64),
            'is_guest' => true,
            'customer_name' => 'Privacy Test',
            'customer_email' => 'buyer@example.com',
            'customer_phone' => '9988776655',
            'shipping_address_line_1' => 'Secret Street 99',
            'shipping_city' => 'Jaipur',
            'shipping_state' => 'Rajasthan',
            'shipping_postal_code' => '302001',
            'shipping_country' => 'India',
            'subtotal' => 1299,
            'grand_total' => 1299,
            'status' => 'shipped',
            'courier_name' => 'BlueDart',
            'tracking_number' => 'BD123456',
        ]);
        Payment::create([
            'order_id' => $order->id,
            'payment_method' => 'manual_upi',
            'amount' => 1299,
            'status' => 'paid',
        ]);

        $step1Order = $this->postJson('/chatbot/message', [
            'conversation_token' => $token,
            'message' => 'Track order DA-20261207-VERIFY',
        ])->assertStatus(200);

        $this->assertSame('order_tracking.awaiting_contact', $step1Order->json('state.current_step'));
        $this->assertNull($step1Order->json('order'));
        $this->assertStringNotContainsString('BD123456', (string) $step1Order->json('text'));

        // Confirm matching email unlocks safe tracking status (without raw street address)
        $step2Order = $this->postJson('/chatbot/message', [
            'conversation_token' => $token,
            'message' => 'buyer@example.com',
        ])->assertStatus(200);
        $this->assertSame('shipped', $step2Order->json('order.status'));
        $this->assertSame('BD123456', $step2Order->json('order.tracking_number'));
        $this->assertStringNotContainsString('Secret Street 99', (string) $step2Order->json('text'));
    }
}
