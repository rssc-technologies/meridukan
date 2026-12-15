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
        if (! Schema::hasTable('delivery_addresses')) {
            Schema::create('delivery_addresses', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('customer_id')->constrained('users')->cascadeOnDelete();
                $table->string('name');
                $table->string('mobile', 20);
                $table->string('address_line_1');
                $table->string('address_line_2')->nullable();
                $table->string('city');
                $table->string('state');
                $table->string('pincode', 20);
                $table->string('landmark')->nullable();
                $table->boolean('is_default')->default(false);
                $table->timestamps();
                $table->softDeletes();

                $table->index(['customer_id', 'is_default']);
            });

            return;
        }

        if (! Schema::hasColumn('delivery_addresses', 'customer_id')) {
            Schema::table('delivery_addresses', function (Blueprint $table): void {
                $table->unsignedBigInteger('customer_id')->nullable()->after('id');
            });
        }

        $columns = [
            'name' => fn (Blueprint $table) => $table->string('name')->nullable(),
            'mobile' => fn (Blueprint $table) => $table->string('mobile', 20)->nullable(),
            'address_line_1' => fn (Blueprint $table) => $table->string('address_line_1')->nullable(),
            'address_line_2' => fn (Blueprint $table) => $table->string('address_line_2')->nullable(),
            'city' => fn (Blueprint $table) => $table->string('city')->nullable(),
            'state' => fn (Blueprint $table) => $table->string('state')->nullable(),
            'pincode' => fn (Blueprint $table) => $table->string('pincode', 20)->nullable(),
            'landmark' => fn (Blueprint $table) => $table->string('landmark')->nullable(),
            'is_default' => fn (Blueprint $table) => $table->boolean('is_default')->default(false),
            'deleted_at' => fn (Blueprint $table) => $table->softDeletes(),
        ];

        foreach ($columns as $column => $callback) {
            if (! Schema::hasColumn('delivery_addresses', $column)) {
                Schema::table('delivery_addresses', $callback);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Keep table for historical addresses.
    }
};
