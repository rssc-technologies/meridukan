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
        if (! Schema::hasTable('carts')) {
            Schema::create('carts', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('customer_id')->constrained('users')->cascadeOnDelete();
                $table->timestamps();
                $table->unique('customer_id');
            });

            return;
        }

        if (! Schema::hasColumn('carts', 'customer_id')) {
            Schema::table('carts', function (Blueprint $table): void {
                $table->unsignedBigInteger('customer_id')->nullable()->after('id');
            });

            if (Schema::hasColumn('carts', 'user_id')) {
                DB::statement('UPDATE carts SET customer_id = user_id WHERE customer_id IS NULL');
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Keep table for backward compatibility with old cart data.
    }
};
