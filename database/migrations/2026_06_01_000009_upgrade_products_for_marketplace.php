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
        if (! Schema::hasTable('products')) {
            return;
        }

        Schema::table('products', function (Blueprint $table): void {
            if (! Schema::hasColumn('products', 'shop_id')) {
                $table->foreignId('shop_id')->nullable()->after('id')->constrained('shops')->nullOnDelete();
            }

            if (! Schema::hasColumn('products', 'name')) {
                $table->string('name')->nullable()->after('product_category_id');
            }

            if (! Schema::hasColumn('products', 'image')) {
                $table->string('image')->nullable()->after('description');
            }

            if (! Schema::hasColumn('products', 'unit')) {
                $table->string('unit', 50)->nullable()->after('image');
            }

            if (! Schema::hasColumn('products', 'price')) {
                $table->decimal('price', 10, 2)->nullable()->after('unit');
            }

            if (! Schema::hasColumn('products', 'stock_quantity')) {
                $table->decimal('stock_quantity', 10, 2)->nullable()->after('price');
            }

            if (! Schema::hasColumn('products', 'is_available')) {
                $table->boolean('is_available')->default(true)->after('stock_quantity');
            }
        });

        DB::table('products')
            ->whereNull('name')
            ->whereNotNull('product_name')
            ->update(['name' => DB::raw('product_name')]);

        DB::table('products')
            ->whereNull('image')
            ->whereNotNull('product_image')
            ->update(['image' => DB::raw('product_image')]);

        DB::table('products')
            ->whereNull('price')
            ->whereNotNull('product_price')
            ->update(['price' => DB::raw('product_price')]);

        DB::table('products')
            ->whereNull('stock_quantity')
            ->whereNotNull('product_stock')
            ->update(['stock_quantity' => DB::raw('product_stock')]);

        DB::table('products')
            ->whereNull('is_available')
            ->update(['is_available' => true]);

        if (! $this->hasIndex('products', 'products_shop_id_status_index')) {
            Schema::table('products', function (Blueprint $table): void {
                $table->index(['shop_id', 'status'], 'products_shop_id_status_index');
            });
        }

        if (! $this->hasIndex('products', 'products_shop_id_is_available_index')) {
            Schema::table('products', function (Blueprint $table): void {
                $table->index(['shop_id', 'is_available'], 'products_shop_id_is_available_index');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Compatibility migration; keep columns.
    }

    private function hasIndex(string $table, string $indexName): bool
    {
        if (DB::getDriverName() !== 'mysql') {
            return false;
        }

        return DB::table('information_schema.STATISTICS')
            ->where('TABLE_SCHEMA', DB::getDatabaseName())
            ->where('TABLE_NAME', $table)
            ->where('INDEX_NAME', $indexName)
            ->exists();
    }
};
