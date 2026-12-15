<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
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

        if (! Schema::hasColumn('order_items', 'product_name')) {
            Schema::table('order_items', function (Blueprint $table): void {
                $table->string('product_name')->nullable()->after('product_id');
            });
        }

        if (! Schema::hasColumn('order_items', 'product_price')) {
            Schema::table('order_items', function (Blueprint $table): void {
                $table->decimal('product_price', 10, 2)->nullable()->after('product_name');
            });
        }

        if (! Schema::hasColumn('order_items', 'item_total')) {
            Schema::table('order_items', function (Blueprint $table): void {
                $table->decimal('item_total', 12, 2)->nullable()->after('quantity');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Keep snapshot columns for order history.
    }
};
