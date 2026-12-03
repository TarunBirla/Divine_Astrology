<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('navigation_items')) {
            Schema::create('navigation_items', function (Blueprint $table) {
                $table->id();
                $table->foreignId('parent_id')
                    ->nullable()
                    ->constrained('navigation_items')
                    ->cascadeOnDelete();
                $table->string('title', 120);
                $table->string('slug', 140)->nullable();
                $table->string('url', 255);
                $table->string('group_key', 40)->default('general')->index();
                $table->unsignedTinyInteger('columns')->default(1);
                $table->string('swatch_color', 30)->nullable();
                $table->unsignedInteger('sort_order')->default(0);
                $table->boolean('is_active')->default(true)->index();
                $table->timestamps();

                $table->index(['parent_id', 'is_active', 'sort_order']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('navigation_items');
    }
};
