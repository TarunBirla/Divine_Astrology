<?php

namespace Tests\Feature;

use App\Models\Product;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ChatbotFrontendWidgetTest extends TestCase
{
    use RefreshDatabase;

    public function test_storefront_renders_divine_aura_assistant_widget_and_endpoints(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/')
            ->assertStatus(200)
            ->assertSee('Crystal ऊर्जा Assistant')
            ->assertSee('Your Personal Spiritual Shopping Assistant')
            ->assertSee('js/chatbot.js')
            ->assertSee('chatbot\/start', false)
            ->assertSee('chatbot\/message', false)
            ->assertSee('chatbot\/action', false)
            ->assertSee('chatbot\/history', false)
            ->assertSee('chatbot\/clear', false)
            ->assertSee('40 Min Astrology')
            ->assertSee('10 Min Crystal')
            ->assertDontSee('Book Consultation (50 Min)')
            ->assertDontSee('Step 1 of 2 &bull; Date &amp; Slot', false)
            ->assertDontSee('UPI / Transaction Ref (Optional)');
    }

    public function test_widget_interactive_quick_actions_add_to_bag_history_and_clear(): void
    {
        $this->seed(DatabaseSeeder::class);

        // 1. Start widget session
        $start = $this->postJson('/chatbot/start')
            ->assertStatus(200)
            ->assertJsonPath('brand.name', 'Crystal ऊर्जा Assistant')
            ->assertJsonPath('brand.subtitle', 'Your Personal Spiritual Shopping Assistant');

        $token = $start->json('conversation_token');
        $quickLabels = collect($start->json('quick_actions'))->pluck('label')->all();
        $this->assertEquals([
            'Find a Crystal',
            'Explore Products',
            'Book Consultation',
            'Track My Order',
            'Find a Gift',
            'Shipping & Returns',
            'Talk to Support',
        ], $quickLabels);

        // 2. Click "Find a Crystal" -> select "Growth & Abundance" intention
        $this->postJson('/chatbot/action', [
            'conversation_token' => $token,
            'action' => 'quick_action',
            'params' => ['key' => 'find_crystal', 'label' => 'Find a Crystal'],
        ])->assertStatus(200)->assertJsonPath('state.current_step', 'crystal_finder.awaiting_intention');

        $rec = $this->postJson('/chatbot/action', [
            'conversation_token' => $token,
            'action' => 'select_intention',
            'params' => ['slug' => 'growth-abundance', 'label' => 'Growth & Abundance'],
        ])->assertStatus(200);

        $cards = $rec->json('cards');
        $this->assertNotEmpty($cards);
        $firstCard = $cards[0];

        // 3. Click "Add to Bag" from product card inside chat
        $this->postJson('/chatbot/action', [
            'conversation_token' => $token,
            'action' => 'add_to_cart',
            'params' => [
                'product_id' => $firstCard['id'],
                'product_variant_id' => $firstCard['default_variant_id'],
                'quantity' => 1,
            ],
        ])
            ->assertStatus(200)
            ->assertJsonPath('cart_updated', true);

        $this->getJson('/cart/drawer')
            ->assertStatus(200)
            ->assertJsonPath('item_count', 1);

        // 4. Reload history on page refresh & clear chat
        $this->getJson('/chatbot/history?conversation_token=' . $token)
            ->assertStatus(200)
            ->assertJsonPath('ok', true);

        $this->assertGreaterThanOrEqual(4, count($this->getJson('/chatbot/history?conversation_token=' . $token)->json('messages')));

        $this->postJson('/chatbot/clear', ['conversation_token' => $token])
            ->assertStatus(200)
            ->assertJsonPath('ok', true);
    }
}
