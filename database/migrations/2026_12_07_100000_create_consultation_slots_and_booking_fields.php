<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('consultation_slots')) {
            Schema::create('consultation_slots', function (Blueprint $table) {
                $table->id();
                $table->date('slot_date')->index();
                $table->string('start_time', 32);
                $table->unsignedSmallInteger('duration_minutes')->default(50);
                $table->decimal('price', 10, 2)->default(1100.00);
                $table->boolean('is_booked')->default(false)->index();
                $table->boolean('is_active')->default(true)->index();
                $table->unsignedBigInteger('booked_booking_id')->nullable();
                $table->timestamps();

                $table->unique(['slot_date', 'start_time']);
            });
        }

        if (Schema::hasTable('enquiries')) {
            Schema::table('enquiries', function (Blueprint $table) {
                if (! Schema::hasColumn('enquiries', 'consultation_slot_id')) {
                    $table->unsignedBigInteger('consultation_slot_id')->nullable()->after('preferred_time');
                }
                if (! Schema::hasColumn('enquiries', 'consultation_price')) {
                    $table->decimal('consultation_price', 10, 2)->nullable()->after('consultation_slot_id');
                }
                if (! Schema::hasColumn('enquiries', 'payment_reference')) {
                    $table->string('payment_reference', 150)->nullable()->after('consultation_price');
                }
                if (! Schema::hasColumn('enquiries', 'payment_status')) {
                    $table->string('payment_status', 40)->nullable()->default('pending')->after('payment_reference');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('enquiries')) {
            Schema::table('enquiries', function (Blueprint $table) {
                foreach (['payment_status', 'payment_reference', 'consultation_price', 'consultation_slot_id'] as $col) {
                    if (Schema::hasColumn('enquiries', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }

        Schema::dropIfExists('consultation_slots');
    }
};
