<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('orders')) {
            Schema::table('orders', function (Blueprint $table) {
                if (! Schema::hasColumn('orders', 'delhivery_waybill')) {
                    $table->string('delhivery_waybill', 80)->nullable()->index()->after('tracking_number');
                }
                if (! Schema::hasColumn('orders', 'delhivery_status')) {
                    $table->string('delhivery_status', 100)->nullable()->after('delhivery_waybill');
                }
                if (! Schema::hasColumn('orders', 'delhivery_last_location')) {
                    $table->string('delhivery_last_location', 180)->nullable()->after('delhivery_status');
                }
                if (! Schema::hasColumn('orders', 'delhivery_tracked_at')) {
                    $table->timestamp('delhivery_tracked_at')->nullable()->after('delhivery_last_location');
                }
                if (! Schema::hasColumn('orders', 'delhivery_tracking_data')) {
                    $table->json('delhivery_tracking_data')->nullable()->after('delhivery_tracked_at');
                }
                if (! Schema::hasColumn('orders', 'manifested_at')) {
                    $table->timestamp('manifested_at')->nullable()->after('delhivery_tracking_data');
                }
            });
        }

        if (Schema::hasTable('payments')) {
            Schema::table('payments', function (Blueprint $table) {
                if (! Schema::hasColumn('payments', 'gateway_name')) {
                    $table->string('gateway_name', 40)->nullable()->after('payment_method');
                }
                if (! Schema::hasColumn('payments', 'gateway_mode')) {
                    $table->string('gateway_mode', 20)->nullable()->after('gateway_name');
                }
                if (! Schema::hasColumn('payments', 'gateway_order_id')) {
                    $table->string('gateway_order_id', 100)->nullable()->index()->after('transaction_reference');
                }
                if (! Schema::hasColumn('payments', 'gateway_payment_id')) {
                    $table->string('gateway_payment_id', 100)->nullable()->index()->after('gateway_order_id');
                }
                if (! Schema::hasColumn('payments', 'gateway_method')) {
                    $table->string('gateway_method', 50)->nullable()->after('gateway_payment_id');
                }
                if (! Schema::hasColumn('payments', 'gateway_payload')) {
                    $table->json('gateway_payload')->nullable()->after('notes');
                }
            });
        }

        if (Schema::hasTable('payment_transactions')) {
            Schema::table('payment_transactions', function (Blueprint $table) {
                if (! Schema::hasColumn('payment_transactions', 'gateway_name')) {
                    $table->string('gateway_name', 40)->nullable()->after('transaction_reference');
                }
                if (! Schema::hasColumn('payment_transactions', 'gateway_mode')) {
                    $table->string('gateway_mode', 20)->nullable()->after('gateway_name');
                }
                if (! Schema::hasColumn('payment_transactions', 'amount')) {
                    $table->decimal('amount', 10, 2)->nullable()->after('gateway_mode');
                }
                if (! Schema::hasColumn('payment_transactions', 'currency')) {
                    $table->string('currency', 10)->nullable()->after('amount');
                }
                if (! Schema::hasColumn('payment_transactions', 'metadata')) {
                    $table->json('metadata')->nullable()->after('note');
                }
            });
        }

        if (! Schema::hasTable('delhivery_logs')) {
            Schema::create('delhivery_logs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('order_id')->nullable()->constrained('orders')->nullOnDelete();
                $table->string('action', 40)->index();
                $table->string('waybill', 80)->nullable()->index();
                $table->string('pincode', 20)->nullable();
                $table->json('request_payload')->nullable();
                $table->json('response_payload')->nullable();
                $table->unsignedSmallInteger('http_status')->nullable();
                $table->boolean('is_success')->default(false)->index();
                $table->text('error_message')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('delhivery_logs');

        if (Schema::hasTable('payment_transactions')) {
            Schema::table('payment_transactions', function (Blueprint $table) {
                foreach (['gateway_name', 'gateway_mode', 'amount', 'currency', 'metadata'] as $col) {
                    if (Schema::hasColumn('payment_transactions', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }

        if (Schema::hasTable('payments')) {
            Schema::table('payments', function (Blueprint $table) {
                foreach (['gateway_name', 'gateway_mode', 'gateway_order_id', 'gateway_payment_id', 'gateway_method', 'gateway_payload'] as $col) {
                    if (Schema::hasColumn('payments', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }

        if (Schema::hasTable('orders')) {
            Schema::table('orders', function (Blueprint $table) {
                foreach (['delhivery_waybill', 'delhivery_status', 'delhivery_last_location', 'delhivery_tracked_at', 'delhivery_tracking_data', 'manifested_at'] as $col) {
                    if (Schema::hasColumn('orders', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};
