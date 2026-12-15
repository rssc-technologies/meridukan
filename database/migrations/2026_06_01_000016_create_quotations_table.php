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
        if (Schema::hasTable('quotations')) {
            return;
        }

        Schema::create('quotations', function (Blueprint $table): void {
            $table->id();
            $table->string('quotation_no')->unique();
            $table->foreignId('parchi_request_id')->constrained('parchi_requests')->cascadeOnDelete();
            $table->foreignId('customer_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('shop_id')->constrained('shops')->cascadeOnDelete();
            $table->decimal('subtotal', 10, 2)->default(0);
            $table->decimal('delivery_charge', 10, 2)->default(0);
            $table->decimal('advance_amount', 10, 2)->default(150);
            $table->decimal('total_amount', 10, 2)->default(0);
            $table->enum('status', ['sent', 'accepted', 'rejected', 'expired'])->default('sent')->index();
            $table->timestamp('valid_until')->nullable();
            $table->text('shopkeeper_note')->nullable();
            $table->text('customer_note')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique('parchi_request_id');
            $table->index(['customer_id', 'status']);
            $table->index(['shop_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quotations');
    }
};
