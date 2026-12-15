<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasTable('products')) {
            return;
        }

        $slugAdded = false;

        Schema::table('products', function (Blueprint $table) use (&$slugAdded): void {
            if (! Schema::hasColumn('products', 'slug')) {
                $table->string('slug')->nullable()->after('product_name');
                $slugAdded = true;
            }

            if (! Schema::hasColumn('products', 'description')) {
                $table->longText('description')->nullable()->after('product_stock');
            }
        });

        if ($slugAdded) {
            $products = DB::table('products')
                ->select('id', 'product_name')
                ->orderBy('id')
                ->get();

            foreach ($products as $product) {
                $baseSlug = Str::slug((string) $product->product_name);
                $baseSlug = $baseSlug !== '' ? $baseSlug : 'product';
                $slug = $baseSlug;
                $counter = 1;

                while (
                    DB::table('products')
                        ->where('slug', $slug)
                        ->where('id', '!=', $product->id)
                        ->exists()
                ) {
                    $slug = $baseSlug.'-'.$counter;
                    $counter++;
                }

                DB::table('products')
                    ->where('id', $product->id)
                    ->update(['slug' => $slug]);
            }

            Schema::table('products', function (Blueprint $table): void {
                $table->unique('slug');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Keep additional columns for backward compatibility.
    }
};
