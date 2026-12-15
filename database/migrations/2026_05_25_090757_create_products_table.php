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
        if (! Schema::hasTable('products')) {
            Schema::create('products', function (Blueprint $table) {
                $table->id();
                $table->foreignId('shopkeeper_id')->constrained('users')->cascadeOnDelete();
                $table->foreignId('product_category_id')->constrained('product_categories')->restrictOnDelete();
                $table->string('product_image');
                $table->string('product_name');
                $table->decimal('product_price', 10, 2)->default(0);
                $table->unsignedInteger('product_stock')->default(0);
                $table->enum('status', ['active', 'inactive'])->default('active')->index();
                $table->timestamps();
                $table->softDeletes();

                $table->index(['shopkeeper_id', 'product_name']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('products')) {
            Schema::drop('products');
        }
    }
};
