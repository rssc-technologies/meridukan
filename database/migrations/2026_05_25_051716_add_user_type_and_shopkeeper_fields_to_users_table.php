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
        Schema::table('users', function (Blueprint $table) {
            $table->enum('user_type', ['customer', 'shopkeeper'])->default('customer')->index();
            $table->string('mobile', 20)->nullable()->unique();
            $table->text('address')->nullable();
            $table->string('shop_name')->nullable();
            $table->string('owner_name')->nullable();
            $table->foreignId('shop_category_id')->nullable()->constrained('shop_categories')->nullOnDelete();
            $table->text('business_address')->nullable();
            $table->string('business_document_path')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['shop_category_id']);
            $table->dropColumn([
                'user_type',
                'mobile',
                'address',
                'shop_name',
                'owner_name',
                'shop_category_id',
                'business_address',
                'business_document_path',
            ]);
        });
    }
};
