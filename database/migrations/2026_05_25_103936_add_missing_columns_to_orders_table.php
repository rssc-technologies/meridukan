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
        if (! Schema::hasTable('orders')) {
            return;
        }

        if (! Schema::hasColumn('orders', 'order_name')) {
            Schema::table('orders', function (Blueprint $table): void {
                $table->string('order_name')->nullable()->after('order_number');
            });
        }

        if (! Schema::hasColumn('orders', 'payment_status')) {
            Schema::table('orders', function (Blueprint $table): void {
                $table->enum('payment_status', ['pending', 'paid', 'failed', 'refunded'])
                    ->default('pending')
                    ->after('status')
                    ->index();
            });
        }

        if (Schema::hasColumn('orders', 'status') && DB::getDriverName() === 'mysql') {
            DB::statement(
                "ALTER TABLE orders MODIFY status ENUM('pending','packed','processing','shipped','completed','cancelled','active') NOT NULL DEFAULT 'pending'"
            );
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasTable('orders')) {
            return;
        }

        if (Schema::hasColumn('orders', 'payment_status')) {
            Schema::table('orders', function (Blueprint $table): void {
                $table->dropColumn('payment_status');
            });
        }

        if (Schema::hasColumn('orders', 'order_name')) {
            Schema::table('orders', function (Blueprint $table): void {
                $table->dropColumn('order_name');
            });
        }

        if (Schema::hasColumn('orders', 'status') && DB::getDriverName() === 'mysql') {
            DB::statement(
                "ALTER TABLE orders MODIFY status ENUM('pending','processing','active','completed','cancelled') NOT NULL DEFAULT 'pending'"
            );
        }
    }
};
