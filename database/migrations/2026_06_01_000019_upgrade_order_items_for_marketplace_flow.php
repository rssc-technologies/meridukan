<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasTable('order_items')) {
            return;
        }

        Schema::table('order_items', function (Blueprint $table): void {
            if (! Schema::hasColumn('order_items', 'unit')) {
                $table->string('unit', 50)->nullable()->after('quantity');
            }

            if (! Schema::hasColumn('order_items', 'price')) {
                $table->decimal('price', 10, 2)->nullable()->after('unit');
            }

            if (! Schema::hasColumn('order_items', 'total')) {
                $table->decimal('total', 10, 2)->nullable()->after('price');
            }
        });

        DB::table('order_items')
            ->whereNull('price')
            ->whereNotNull('unit_price')
            ->update(['price' => DB::raw('unit_price')]);

        DB::table('order_items')
            ->whereNull('price')
            ->whereNotNull('product_price')
            ->update(['price' => DB::raw('product_price')]);

        DB::table('order_items')
            ->whereNull('total')
            ->whereNotNull('total_price')
            ->update(['total' => DB::raw('total_price')]);

        DB::table('order_items')
            ->whereNull('total')
            ->whereNotNull('item_total')
            ->update(['total' => DB::raw('item_total')]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Compatibility migration; keep columns.
    }
};
