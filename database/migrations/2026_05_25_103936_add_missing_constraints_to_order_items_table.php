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
        if (! Schema::hasTable('order_items') || DB::getDriverName() !== 'mysql') {
            return;
        }

        if (
            Schema::hasColumn('order_items', 'order_id') &&
            Schema::hasColumn('order_items', 'product_id') &&
            ! $this->hasIndex('order_items', 'order_items_order_id_product_id_index')
        ) {
            Schema::table('order_items', function (Blueprint $table): void {
                $table->index(['order_id', 'product_id']);
            });
        }

        if (Schema::hasColumn('order_items', 'order_id') && ! $this->hasForeignKey('order_items_order_id_foreign')) {
            Schema::table('order_items', function (Blueprint $table): void {
                $table->foreign('order_id', 'order_items_order_id_foreign')
                    ->references('id')
                    ->on('orders')
                    ->cascadeOnDelete();
            });
        }

        if (Schema::hasColumn('order_items', 'product_id') && ! $this->hasForeignKey('order_items_product_id_foreign')) {
            Schema::table('order_items', function (Blueprint $table): void {
                $table->foreign('product_id', 'order_items_product_id_foreign')
                    ->references('id')
                    ->on('products')
                    ->nullOnDelete();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasTable('order_items') || DB::getDriverName() !== 'mysql') {
            return;
        }

        if ($this->hasForeignKey('order_items_order_id_foreign')) {
            Schema::table('order_items', function (Blueprint $table): void {
                $table->dropForeign('order_items_order_id_foreign');
            });
        }

        if ($this->hasForeignKey('order_items_product_id_foreign')) {
            Schema::table('order_items', function (Blueprint $table): void {
                $table->dropForeign('order_items_product_id_foreign');
            });
        }

        if ($this->hasIndex('order_items', 'order_items_order_id_product_id_index')) {
            Schema::table('order_items', function (Blueprint $table): void {
                $table->dropIndex('order_items_order_id_product_id_index');
            });
        }
    }

    private function hasForeignKey(string $constraintName): bool
    {
        return DB::table('information_schema.TABLE_CONSTRAINTS')
            ->where('TABLE_SCHEMA', DB::getDatabaseName())
            ->where('TABLE_NAME', 'order_items')
            ->where('CONSTRAINT_NAME', $constraintName)
            ->where('CONSTRAINT_TYPE', 'FOREIGN KEY')
            ->exists();
    }

    private function hasIndex(string $table, string $indexName): bool
    {
        return DB::table('information_schema.STATISTICS')
            ->where('TABLE_SCHEMA', DB::getDatabaseName())
            ->where('TABLE_NAME', $table)
            ->where('INDEX_NAME', $indexName)
            ->exists();
    }
};
