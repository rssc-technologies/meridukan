<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasTable('cart_items')) {
            Schema::create('cart_items', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('customer_id')->constrained('users')->cascadeOnDelete();
                $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
                $table->unsignedInteger('quantity')->default(1);
                $table->timestamps();

                $table->unique(['customer_id', 'product_id']);
                $table->index(['customer_id', 'created_at']);
            });

            return;
        }

        if (! Schema::hasColumn('cart_items', 'customer_id')) {
            Schema::table('cart_items', function (Blueprint $table): void {
                $table->unsignedBigInteger('customer_id')->nullable()->after('id');
            });
        }

        if (! Schema::hasColumn('cart_items', 'product_id')) {
            Schema::table('cart_items', function (Blueprint $table): void {
                $table->unsignedBigInteger('product_id')->nullable()->after('customer_id');
            });
        }

        if (! Schema::hasColumn('cart_items', 'quantity')) {
            Schema::table('cart_items', function (Blueprint $table): void {
                $table->unsignedInteger('quantity')->default(1)->after('product_id');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Keep table for data safety.
    }
};
