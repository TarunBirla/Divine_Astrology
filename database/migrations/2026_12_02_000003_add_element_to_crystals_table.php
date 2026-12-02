<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('crystals')) {
            return;
        }

        Schema::table('crystals', function (Blueprint $table) {
            if (! Schema::hasColumn('crystals', 'element')) {
                $table->string('element', 100)->nullable()->after('chakra');
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('crystals') || ! Schema::hasColumn('crystals', 'element')) {
            return;
        }

        Schema::table('crystals', function (Blueprint $table) {
            $table->dropColumn('element');
        });
    }
};
