<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('certificates')) {
            Schema::create('certificates', function (Blueprint $table) {
                $table->id();
                $table->string('title', 180);
                $table->string('slug', 200)->unique();
                $table->string('recipient_name', 120)->default('Ankita Garg');
                $table->string('conferred_title', 120)->nullable();
                $table->string('issuing_institute', 180)->default('Academy Of Vedic Vidya');
                $table->string('accreditation_note', 255)->nullable();
                $table->string('student_id', 80)->nullable();
                $table->string('certificate_number', 100)->nullable();
                $table->string('issued_date', 80)->nullable();
                $table->text('description')->nullable();
                $table->string('image_path', 255)->nullable();
                $table->string('pdf_path', 255)->nullable();
                $table->unsignedInteger('sort_order')->default(0);
                $table->boolean('is_featured')->default(true);
                $table->boolean('is_active')->default(true)->index();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('gallery_items')) {
            Schema::create('gallery_items', function (Blueprint $table) {
                $table->id();
                $table->string('title', 160);
                $table->string('slug', 180)->unique();
                $table->string('category', 80)->default('Sanctuary')->index();
                $table->string('caption', 400)->nullable();
                $table->string('image_path', 255)->nullable();
                $table->string('alt_text', 180)->nullable();
                $table->unsignedInteger('sort_order')->default(0);
                $table->boolean('is_featured')->default(false);
                $table->boolean('is_active')->default(true)->index();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('gallery_items');
        Schema::dropIfExists('certificates');
    }
};
