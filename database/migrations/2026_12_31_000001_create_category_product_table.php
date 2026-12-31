<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('category_product')) {
            Schema::create('category_product', function (Blueprint $table) {
                $table->id();
                $table->foreignId('category_id')->constrained('categories')->cascadeOnDelete();
                $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
                $table->unique(['category_id', 'product_id']);
            });
        }

        if (Schema::hasTable('products') && Schema::hasTable('categories')) {
            $rows = DB::table('products')
                ->whereNotNull('category_id')
                ->get(['id', 'category_id']);

            $nowInsert = [];
            foreach ($rows as $row) {
                $nowInsert[] = [
                    'category_id' => $row->category_id,
                    'product_id' => $row->id,
                ];
            }

            foreach (array_chunk($nowInsert, 200) as $chunk) {
                DB::table('category_product')->insertOrIgnore($chunk);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('category_product');
    }
};
