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
        if (! Schema::hasTable('orders')) {
            Schema::create('orders', function (Blueprint $table) {
                $table->id();
                $table->string('order_number')->unique();
                $table->foreignId('customer_id')->constrained('users')->cascadeOnDelete();
                $table->foreignId('shopkeeper_id')->constrained('users')->cascadeOnDelete();
                $table->decimal('total_amount', 12, 2)->default(0);
                $table->enum('status', ['pending', 'processing', 'active', 'completed', 'cancelled'])
                    ->default('pending')
                    ->index();
                $table->timestamp('placed_at')->nullable();
                $table->timestamps();

                $table->index(['shopkeeper_id', 'status']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('orders')) {
            Schema::drop('orders');
        }
    }
};
