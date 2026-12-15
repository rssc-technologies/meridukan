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
        if (! Schema::hasTable('orders')) {
            return;
        }

        Schema::table('orders', function (Blueprint $table): void {
            if (! Schema::hasColumn('orders', 'order_no')) {
                $table->string('order_no')->nullable()->after('id');
            }

            if (! Schema::hasColumn('orders', 'quotation_id')) {
                $table->foreignId('quotation_id')->nullable()->after('order_name')->constrained('quotations')->nullOnDelete();
            }

            if (! Schema::hasColumn('orders', 'parchi_request_id')) {
                $table->foreignId('parchi_request_id')->nullable()->after('quotation_id')->constrained('parchi_requests')->nullOnDelete();
            }

            if (! Schema::hasColumn('orders', 'shop_id')) {
                $table->foreignId('shop_id')->nullable()->after('shopkeeper_id')->constrained('shops')->nullOnDelete();
            }

            if (! Schema::hasColumn('orders', 'delivery_charge')) {
                $table->decimal('delivery_charge', 10, 2)->default(0)->after('subtotal');
            }

            if (! Schema::hasColumn('orders', 'advance_amount')) {
                $table->decimal('advance_amount', 10, 2)->default(150)->after('delivery_charge');
            }

            if (! Schema::hasColumn('orders', 'remaining_amount')) {
                $table->decimal('remaining_amount', 10, 2)->default(0)->after('advance_amount');
            }

            if (! Schema::hasColumn('orders', 'confirmed_at')) {
                $table->timestamp('confirmed_at')->nullable()->after('placed_at');
            }

            if (! Schema::hasColumn('orders', 'delivered_at')) {
                $table->timestamp('delivered_at')->nullable()->after('confirmed_at');
            }

            if (! Schema::hasColumn('orders', 'cancelled_at')) {
                $table->timestamp('cancelled_at')->nullable()->after('delivered_at');
            }

            if (! Schema::hasColumn('orders', 'cancel_reason')) {
                $table->text('cancel_reason')->nullable()->after('cancelled_at');
            }

            if (! Schema::hasColumn('orders', 'deleted_at')) {
                $table->softDeletes();
            }
        });

        DB::table('orders')
            ->whereNull('order_no')
            ->whereNotNull('order_number')
            ->update(['order_no' => DB::raw('order_number')]);

        DB::table('orders')
            ->whereNull('remaining_amount')
            ->update(['remaining_amount' => DB::raw('GREATEST(total_amount - advance_amount, 0)')]);

        if (DB::getDriverName() === 'mysql' && Schema::hasColumn('orders', 'status')) {
            DB::statement(
                "ALTER TABLE orders MODIFY status ENUM('pending','cancelled','confirmed','delivered','packed','processing','shipped','completed','active') NOT NULL DEFAULT 'pending'"
            );
        }

        if (DB::getDriverName() === 'mysql' && Schema::hasColumn('orders', 'payment_status')) {
            DB::statement(
                "ALTER TABLE orders MODIFY payment_status ENUM('unpaid','advance_paid','paid','refunded','pending','failed') NOT NULL DEFAULT 'unpaid'"
            );
        }

        if (! $this->hasIndex('orders', 'orders_order_no_unique') && Schema::hasColumn('orders', 'order_no')) {
            Schema::table('orders', function (Blueprint $table): void {
                $table->unique('order_no');
            });
        }

        if (! $this->hasIndex('orders', 'orders_shop_id_status_index') && Schema::hasColumn('orders', 'shop_id')) {
            Schema::table('orders', function (Blueprint $table): void {
                $table->index(['shop_id', 'status'], 'orders_shop_id_status_index');
            });
        }

        if (! $this->hasIndex('orders', 'orders_customer_id_status_index')) {
            Schema::table('orders', function (Blueprint $table): void {
                $table->index(['customer_id', 'status'], 'orders_customer_id_status_index');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Compatibility migration; keep columns.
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
