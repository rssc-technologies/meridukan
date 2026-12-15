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
        if (! Schema::hasTable('delivery_addresses')) {
            return;
        }

        Schema::table('delivery_addresses', function (Blueprint $table): void {
            if (! Schema::hasColumn('delivery_addresses', 'mobile')) {
                $table->string('mobile', 20)->nullable()->after('name');
            }

            if (! Schema::hasColumn('delivery_addresses', 'latitude')) {
                $table->decimal('latitude', 10, 7)->nullable()->after('pincode');
            }

            if (! Schema::hasColumn('delivery_addresses', 'longitude')) {
                $table->decimal('longitude', 10, 7)->nullable()->after('latitude');
            }
        });

        DB::table('delivery_addresses')
            ->whereNull('mobile')
            ->whereNotNull('mobile')
            ->update(['mobile' => DB::raw('mobile')]);

        if (! $this->hasIndex('delivery_addresses', 'delivery_addresses_customer_default_idx')) {
            Schema::table('delivery_addresses', function (Blueprint $table): void {
                $table->index(['customer_id', 'is_default'], 'delivery_addresses_customer_default_idx');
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
