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
        if (Schema::hasTable('parchi_requests')) {
            return;
        }

        Schema::create('parchi_requests', function (Blueprint $table): void {
            $table->id();
            $table->string('request_no')->unique();
            $table->foreignId('customer_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('shop_id')->constrained('shops')->cascadeOnDelete();
            $table->foreignId('delivery_address_id')->nullable()->constrained('delivery_addresses')->nullOnDelete();
            $table->enum('input_type', ['text', 'image', 'voice', 'mixed'])->default('text');
            $table->longText('raw_text')->nullable();
            $table->longText('ai_extracted_text')->nullable();
            $table->enum('status', ['pending', 'quoted', 'accepted', 'cancelled', 'converted_to_order'])
                ->default('pending')
                ->index();
            $table->text('customer_note')->nullable();
            $table->text('shopkeeper_note')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['customer_id', 'status']);
            $table->index(['shop_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('parchi_requests');
    }
};
