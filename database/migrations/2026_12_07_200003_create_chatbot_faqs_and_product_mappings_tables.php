<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('chatbot_faqs', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 120)->unique();
            $table->string('question', 255);
            $table->string('category', 60)->default('general')->index();
            $table->text('keywords')->nullable();
            $table->text('answer');
            $table->string('action_label', 80)->nullable();
            $table->string('action_route', 120)->nullable();
            $table->string('linked_page_slug', 120)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->unsignedInteger('hit_count')->default(0);
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();

            $table->index(['is_active', 'category', 'sort_order'], 'chatbot_faqs_lookup_idx');
        });

        Schema::create('chatbot_product_intentions', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 80)->unique();
            $table->string('name', 120);
            $table->string('tagline', 255)->nullable();
            $table->text('description')->nullable();
            $table->text('keywords')->nullable();
            $table->foreignId('linked_meaning_id')->nullable()->constrained('meanings')->nullOnDelete();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();

            $table->index(['is_active', 'sort_order'], 'chatbot_intentions_lookup_idx');
        });

        Schema::create('chatbot_product_mappings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('intention_id')->constrained('chatbot_product_intentions')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->unsignedSmallInteger('priority_order')->default(0);
            $table->string('recommendation_note', 255)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['intention_id', 'product_id'], 'chatbot_intention_product_unique');
            $table->index(['intention_id', 'is_active', 'priority_order'], 'chatbot_prod_map_lookup_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chatbot_product_mappings');
        Schema::dropIfExists('chatbot_product_intentions');
        Schema::dropIfExists('chatbot_faqs');
    }
};
