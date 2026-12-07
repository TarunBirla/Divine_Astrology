<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('chatbot_conversations', function (Blueprint $table) {
            $table->id();
            $table->string('conversation_token', 64)->unique();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('session_id', 120)->nullable()->index();
            $table->string('channel', 30)->default('web_widget');
            $table->string('current_intent', 80)->nullable()->index();
            $table->string('current_step', 80)->nullable();
            $table->json('state')->nullable();
            $table->string('status', 20)->default('active')->index(); // active | closed | expired
            $table->timestamp('last_activity_at')->nullable()->index();
            $table->timestamp('expires_at')->nullable()->index();
            $table->timestamps();

            $table->index(['user_id', 'status'], 'chatbot_conv_user_status_idx');
            $table->index(['session_id', 'status'], 'chatbot_conv_sess_status_idx');
        });

        Schema::create('chatbot_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('conversation_id')->constrained('chatbot_conversations')->cascadeOnDelete();
            $table->string('sender', 20)->index(); // customer | bot
            $table->string('message_type', 30)->default('text'); // text | action | product_cards | slot_picker | order_card | faq
            $table->text('raw_text')->nullable();
            $table->text('normalized_text')->nullable();
            $table->foreignId('matched_intent_id')->nullable()->constrained('chatbot_intents')->nullOnDelete();
            $table->string('matched_intent_slug', 80)->nullable()->index();
            $table->decimal('confidence_score', 6, 2)->default(0);
            $table->boolean('is_unanswered')->default(false)->index();
            $table->boolean('is_resolved')->default(false)->index();
            $table->json('payload')->nullable();
            $table->timestamps();

            $table->index(['conversation_id', 'id'], 'chatbot_msg_conv_seq_idx');
            $table->index(['is_unanswered', 'is_resolved', 'created_at'], 'chatbot_msg_unanswered_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chatbot_messages');
        Schema::dropIfExists('chatbot_conversations');
    }
};
