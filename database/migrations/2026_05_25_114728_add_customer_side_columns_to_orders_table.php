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

        if (! Schema::hasColumn('orders', 'delivery_address_id')) {
            Schema::table('orders', function (Blueprint $table): void {
                $table->unsignedBigInteger('delivery_address_id')->nullable()->after('shopkeeper_id');
            });
        }

        if (! Schema::hasColumn('orders', 'subtotal')) {
            Schema::table('orders', function (Blueprint $table): void {
                $table->decimal('subtotal', 12, 2)->default(0)->after('delivery_address_id');
            });
        }

        if (! Schema::hasColumn('orders', 'payment_method')) {
            Schema::table('orders', function (Blueprint $table): void {
                $table->enum('payment_method', ['cod', 'stripe'])->default('cod')->after('total_amount');
            });
        }

        if (! Schema::hasColumn('orders', 'stripe_payment_intent_id')) {
            Schema::table('orders', function (Blueprint $table): void {
                $table->string('stripe_payment_intent_id')->nullable()->after('payment_status');
            });
        }

        if (
            DB::getDriverName() === 'mysql' &&
            Schema::hasColumn('orders', 'delivery_address_id') &&
            Schema::hasTable('delivery_addresses') &&
            ! $this->hasForeignKey('orders_delivery_address_id_foreign')
        ) {
            Schema::table('orders', function (Blueprint $table): void {
                $table->foreign('delivery_address_id', 'orders_delivery_address_id_foreign')
                    ->references('id')
                    ->on('delivery_addresses')
                    ->nullOnDelete();
            });
        }

        if (
            DB::getDriverName() === 'mysql' &&
            Schema::hasColumn('orders', 'status')
        ) {
            DB::statement(
                "ALTER TABLE orders MODIFY status ENUM('pending','packed','processing','shipped','completed','cancelled','active') NOT NULL DEFAULT 'pending'"
            );
        }

        if (
            DB::getDriverName() === 'mysql' &&
            Schema::hasColumn('orders', 'payment_status')
        ) {
            DB::statement(
                "ALTER TABLE orders MODIFY payment_status ENUM('pending','paid','failed','refunded') NOT NULL DEFAULT 'pending'"
            );
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Keep columns for payment and delivery history.
    }

    private function hasForeignKey(string $constraintName): bool
    {
        return DB::table('information_schema.TABLE_CONSTRAINTS')
            ->where('TABLE_SCHEMA', DB::getDatabaseName())
            ->where('TABLE_NAME', 'orders')
            ->where('CONSTRAINT_NAME', $constraintName)
            ->where('CONSTRAINT_TYPE', 'FOREIGN KEY')
            ->exists();
    }
};
