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
        if (! Schema::hasTable('parchis')) {
            Schema::create('parchis', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('customer_id')->constrained('users')->cascadeOnDelete();
                $table->foreignId('shopkeeper_id')->constrained('users')->cascadeOnDelete();
                $table->enum('type', ['image', 'voice']);
                $table->string('file_path');
                $table->text('note')->nullable();
                $table->enum('status', ['pending', 'accepted', 'rejected', 'completed'])->default('pending');
                $table->timestamps();

                $table->index(['customer_id', 'shopkeeper_id']);
            });

            return;
        }

        if (! Schema::hasColumn('parchis', 'customer_id')) {
            Schema::table('parchis', function (Blueprint $table): void {
                $table->unsignedBigInteger('customer_id')->nullable()->after('id');
            });
        }

        if (! Schema::hasColumn('parchis', 'shopkeeper_id')) {
            Schema::table('parchis', function (Blueprint $table): void {
                $table->unsignedBigInteger('shopkeeper_id')->nullable()->after('customer_id');
            });
        }

        if (! Schema::hasColumn('parchis', 'type')) {
            Schema::table('parchis', function (Blueprint $table): void {
                $table->enum('type', ['image', 'voice'])->nullable()->after('shopkeeper_id');
            });
        }

        if (! Schema::hasColumn('parchis', 'file_path')) {
            Schema::table('parchis', function (Blueprint $table): void {
                $table->string('file_path')->nullable()->after('type');
            });
        }

        if (! Schema::hasColumn('parchis', 'note')) {
            Schema::table('parchis', function (Blueprint $table): void {
                $table->text('note')->nullable()->after('file_path');
            });
        }

        if (! Schema::hasColumn('parchis', 'status')) {
            Schema::table('parchis', function (Blueprint $table): void {
                $table->enum('status', ['pending', 'accepted', 'rejected', 'completed'])
                    ->default('pending')
                    ->after('note');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Keep table for uploaded customer records.
    }
};
