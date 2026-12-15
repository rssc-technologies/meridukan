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
        if (! Schema::hasTable('product_categories')) {
            return;
        }

        Schema::table('product_categories', function (Blueprint $table): void {
            if (! Schema::hasColumn('product_categories', 'shop_id')) {
                $table->foreignId('shop_id')->nullable()->after('id')->constrained('shops')->nullOnDelete();
            }

            if (! Schema::hasColumn('product_categories', 'image')) {
                $table->string('image')->nullable()->after('slug');
            }

            if (! Schema::hasColumn('product_categories', 'deleted_at')) {
                $table->softDeletes();
            }
        });

        DB::table('product_categories')
            ->whereNull('image')
            ->whereNotNull('image_path')
            ->update(['image' => DB::raw('image_path')]);

        if (! $this->hasIndex('product_categories', 'product_categories_shop_id_status_index')) {
            Schema::table('product_categories', function (Blueprint $table): void {
                $table->index(['shop_id', 'status'], 'product_categories_shop_id_status_index');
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
