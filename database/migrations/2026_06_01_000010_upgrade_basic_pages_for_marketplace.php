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
        if (! Schema::hasTable('basic_pages')) {
            return;
        }

        Schema::table('basic_pages', function (Blueprint $table): void {
            if (! Schema::hasColumn('basic_pages', 'status')) {
                $table->enum('status', ['active', 'inactive'])->default('active')->after('meta_description')->index();
            }

            if (! Schema::hasColumn('basic_pages', 'deleted_at')) {
                $table->softDeletes();
            }
        });

        DB::table('basic_pages')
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
