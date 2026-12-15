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
        if (Schema::hasTable('parchi_items')) {
            return;
        }

        Schema::create('parchi_items', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('parchi_request_id')->constrained('parchi_requests')->cascadeOnDelete();
            $table->string('product_name');
            $table->decimal('requested_quantity', 10, 2)->nullable();
            $table->string('unit', 50)->nullable();
            $table->text('note')->nullable();
            $table->foreignId('matched_product_id')->nullable()->constrained('products')->nullOnDelete();
            $table->timestamps();

            $table->index('parchi_request_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('parchi_items');
    }
};
