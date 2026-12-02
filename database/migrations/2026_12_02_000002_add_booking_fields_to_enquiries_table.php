<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('enquiries')) {
            return;
        }

        Schema::table('enquiries', function (Blueprint $table) {
            if (! Schema::hasColumn('enquiries', 'practice')) {
                $table->string('practice', 120)->nullable()->after('subject')->index();
            }
            if (! Schema::hasColumn('enquiries', 'preferred_date')) {
                $table->date('preferred_date')->nullable()->after('practice');
            }
            if (! Schema::hasColumn('enquiries', 'preferred_time')) {
                $table->string('preferred_time', 40)->nullable()->after('preferred_date');
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('enquiries')) {
            return;
        }

        Schema::table('enquiries', function (Blueprint $table) {
            foreach (['preferred_time', 'preferred_date', 'practice'] as $col) {
                if (Schema::hasColumn('enquiries', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
