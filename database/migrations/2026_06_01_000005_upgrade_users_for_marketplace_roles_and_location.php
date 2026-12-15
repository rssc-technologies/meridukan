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
        if (! Schema::hasTable('users')) {
            return;
        }

        Schema::table('users', function (Blueprint $table): void {
            if (! Schema::hasColumn('users', 'mobile')) {
                $table->string('mobile', 20)->nullable()->after('email');
            }

            if (! Schema::hasColumn('users', 'role')) {
                $table->enum('role', ['customer', 'shopkeeper', 'admin'])
                    ->default('customer')
                    ->after('mobile')
                    ->index();
            }

            if (! Schema::hasColumn('users', 'status')) {
                $table->enum('status', ['active', 'inactive'])
                    ->default('active')
                    ->after('role')
                    ->index();
            }

            if (! Schema::hasColumn('users', 'latitude')) {
                $table->decimal('latitude', 10, 7)->nullable()->after('status');
            }

            if (! Schema::hasColumn('users', 'longitude')) {
                $table->decimal('longitude', 10, 7)->nullable()->after('latitude');
            }

            if (! Schema::hasColumn('users', 'city')) {
                $table->string('city')->nullable()->after('address');
            }

            if (! Schema::hasColumn('users', 'pincode')) {
                $table->string('pincode', 20)->nullable()->after('city');
            }
        });

        DB::table('users')
            ->whereNull('mobile')
            ->whereNotNull('mobile')
            ->update(['mobile' => DB::raw('mobile')]);

        DB::table('users')
            ->whereNull('role')
            ->update([
                'role' => DB::raw(
                    "CASE user_type
                        WHEN 'shopkeeper' THEN 'shopkeeper'
                        ELSE 'customer'
                    END"
                ),
            ]);

        DB::table('users')
            ->whereNull('status')
            ->update([
                'status' => DB::raw(
                    "CASE account_status
                        WHEN 'inactive' THEN 'inactive'
                        ELSE 'active'
                    END"
                ),
            ]);

        if (! $this->hasIndex('users', 'users_mobile_unique')) {
            Schema::table('users', function (Blueprint $table): void {
                $table->unique('mobile');
            });
        }

        if (! $this->hasIndex('users', 'users_lat_lng_index') && Schema::hasColumn('users', 'latitude') && Schema::hasColumn('users', 'longitude')) {
            Schema::table('users', function (Blueprint $table): void {
                $table->index(['latitude', 'longitude'], 'users_lat_lng_index');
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
