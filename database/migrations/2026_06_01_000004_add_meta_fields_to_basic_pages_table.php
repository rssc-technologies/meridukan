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
        if (! Schema::hasTable('basic_pages')) {
            return;
        }

        Schema::table('basic_pages', function (Blueprint $table): void {
            if (! Schema::hasColumn('basic_pages', 'meta_title')) {
                $table->string('meta_title')->nullable()->after('content');
            }

            if (! Schema::hasColumn('basic_pages', 'meta_description')) {
                $table->text('meta_description')->nullable()->after('meta_title');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Keep additional columns for backward compatibility.
    }
};
