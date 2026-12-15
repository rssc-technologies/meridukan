<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasTable('notifications')) {
            Schema::create('notifications', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->string('title');
                $table->text('message');
                $table->string('type', 100)->default('general');
                $table->boolean('is_read')->default(false);
                $table->timestamp('read_at')->nullable();
                $table->timestamps();

                $table->index(['user_id', 'created_at']);
            });

            return;
        }

        if (! Schema::hasColumn('notifications', 'type')) {
            Schema::table('notifications', function (Blueprint $table): void {
                $table->string('type', 100)->default('general')->after('message');
            });
        }

        if (! Schema::hasColumn('notifications', 'is_read')) {
            Schema::table('notifications', function (Blueprint $table): void {
                $table->boolean('is_read')->default(false)->after('type');
            });
        }

        if (! Schema::hasColumn('notifications', 'read_at')) {
            Schema::table('notifications', function (Blueprint $table): void {
                $table->timestamp('read_at')->nullable()->after('is_read');
            });
        }

        if (! $this->hasIndex('notifications', 'notifications_user_id_created_at_index')) {
            Schema::table('notifications', function (Blueprint $table): void {
                $table->index(['user_id', 'created_at']);
            });
        }

        if (
            DB::getDriverName() === 'mysql' &&
            Schema::hasColumn('notifications', 'user_id') &&
            ! $this->hasForeignKey('notifications_user_id_foreign')
        ) {
            Schema::table('notifications', function (Blueprint $table): void {
                $table->foreign('user_id', 'notifications_user_id_foreign')
                    ->references('id')
                    ->on('users')
                    ->cascadeOnDelete();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Keep structure for backward compatibility.
    }

    private function hasForeignKey(string $constraintName): bool
    {
        if (DB::getDriverName() !== 'mysql') {
            return false;
        }

        return DB::table('information_schema.TABLE_CONSTRAINTS')
            ->where('TABLE_SCHEMA', DB::getDatabaseName())
            ->where('TABLE_NAME', 'notifications')
            ->where('CONSTRAINT_NAME', $constraintName)
            ->where('CONSTRAINT_TYPE', 'FOREIGN KEY')
            ->exists();
    }

    private function hasIndex(string $table, string $indexName): bool
    {
        if (DB::getDriverName() !== 'mysql') {
            return false;
        }

        return DB::table('information_schema.STATISTICS')
            ->where('TABLE_SCHEMA', DB::getDatabaseName())
            ->where('TABLE_NAME', $table)
            ->where('INDEX_NAME', $indexName)
            ->exists();
    }
};
