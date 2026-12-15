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
        if (! Schema::hasTable('shop_categories')) {
            return;
        }

        if (! Schema::hasColumn('shop_categories', 'image_path')) {
            Schema::table('shop_categories', function (Blueprint $table): void {
                $table->string('image_path')->nullable()->after('slug');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Keep image path column for backward compatibility.
    }
};
