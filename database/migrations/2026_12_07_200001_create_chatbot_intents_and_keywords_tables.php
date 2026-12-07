<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('chatbot_intents', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 80)->unique();
            $table->string('name', 120);
            $table->string('category', 50)->default('general')->index();
            $table->unsignedSmallInteger('priority')->default(50)->index();
            $table->decimal('confidence_threshold', 5, 2)->default(1.00);
            $table->string('handler_key', 80);
            $table->text('response_template')->nullable();
            $table->json('follow_up_buttons')->nullable();
            $table->boolean('is_system')->default(true);
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();

            $table->index(['is_active', 'priority'], 'chatbot_intents_active_prio_idx');
        });

        Schema::create('chatbot_intent_keywords', function (Blueprint $table) {
            $table->id();
            $table->foreignId('intent_id')->constrained('chatbot_intents')->cascadeOnDelete();
            $table->string('keyword', 120);
            $table->string('normalized_keyword', 120)->index();
            $table->string('match_type', 20)->default('contains'); // exact | phrase | contains | regex
            $table->boolean('is_synonym')->default(false);
            $table->decimal('weight', 5, 2)->default(1.00);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['intent_id', 'normalized_keyword', 'match_type'], 'chatbot_intent_kw_unique');
            $table->index(['is_active', 'match_type', 'normalized_keyword'], 'chatbot_kw_lookup_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chatbot_intent_keywords');
        Schema::dropIfExists('chatbot_intents');
    }
};
