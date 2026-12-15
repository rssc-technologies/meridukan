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
        if (! Schema::hasTable('shop_categories')) {
            return;
        }

        Schema::table('shop_categories', function (Blueprint $table): void {
            if (! Schema::hasColumn('shop_categories', 'image')) {
                $table->string('image')->nullable()->after('slug');
            }

            if (! Schema::hasColumn('shop_categories', 'status')) {
                $table->enum('status', ['active', 'inactive'])
                    ->default('active')
                    ->after('image')
                    ->index();
            }

            if (! Schema::hasColumn('shop_categories', 'deleted_at')) {
                $table->softDeletes();
            }
        });

        DB::table('shop_categories')
            ->whereNull('image')
            ->whereNotNull('image_path')
            ->update(['image' => DB::raw('image_path')]);

        DB::table('shop_categories')
            ->whereNull('status')
            ->update([
                'status' => DB::raw("CASE WHEN is_active = 1 THEN 'active' ELSE 'inactive' END"),
            ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Compatibility migration; keep columns.
    }
};
