<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('stations')) {
            Schema::create('stations', function (Blueprint $table) {
                $table->id();
                $table->foreignId('branch_id')->constrained()->cascadeOnDelete();
                $table->string('name', 80);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
                $table->unique(['branch_id', 'name']);
            });
        }

        if (! Schema::hasTable('dining_tables')) {
            Schema::create('dining_tables', function (Blueprint $table) {
                $table->id();
                $table->foreignId('branch_id')->constrained()->cascadeOnDelete();
                $table->string('name', 50);
                $table->unsignedSmallInteger('capacity')->default(4);
                $table->char('qr_token', 40)->unique();
                $table->string('status', 20)->default('available');
                $table->boolean('is_active')->default(true);
                $table->timestamps();
                $table->softDeletes();
                $table->unique(['branch_id', 'name']);
            });
        }

        if (! Schema::hasTable('table_sessions')) {
            Schema::create('table_sessions', function (Blueprint $table) {
                $table->id();
                $table->foreignId('branch_id')->constrained()->cascadeOnDelete();
                $table->foreignId('dining_table_id')->constrained()->cascadeOnDelete();
                $table->char('session_token', 40)->unique();
                $table->unsignedSmallInteger('guest_count')->default(1);
                $table->string('status', 20)->default('open');
                $table->timestamp('opened_at')->useCurrent();
                $table->timestamp('closed_at')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('categories')) {
            Schema::create('categories', function (Blueprint $table) {
                $table->id();
                $table->foreignId('restaurant_id')->constrained()->cascadeOnDelete();
                $table->string('name_en', 120);
                $table->string('name_bn', 120)->nullable();
                $table->integer('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (! Schema::hasTable('menu_items')) {
            Schema::create('menu_items', function (Blueprint $table) {
                $table->id();
                $table->foreignId('restaurant_id')->constrained()->cascadeOnDelete();
                $table->foreignId('category_id')->constrained()->restrictOnDelete();
                $table->string('name_en', 150);
                $table->string('name_bn', 150)->nullable();
                $table->text('description_en')->nullable();
                $table->text('description_bn')->nullable();
                $table->string('image_path')->nullable();
                $table->decimal('base_price', 12, 2);
                $table->integer('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (! Schema::hasTable('item_variants')) {
            Schema::create('item_variants', function (Blueprint $table) {
                $table->id();
                $table->foreignId('menu_item_id')->constrained()->cascadeOnDelete();
                $table->string('name', 80);
                $table->decimal('price', 12, 2);
                $table->integer('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('branch_menu_items')) {
            Schema::create('branch_menu_items', function (Blueprint $table) {
                $table->id();
                $table->foreignId('branch_id')->constrained()->cascadeOnDelete();
                $table->foreignId('menu_item_id')->constrained()->cascadeOnDelete();
                $table->foreignId('station_id')->nullable()->constrained()->nullOnDelete();
                $table->decimal('price_override', 12, 2)->nullable();
                $table->boolean('is_available')->default(true);
                $table->timestamps();
                $table->unique(['branch_id', 'menu_item_id']);
            });
        }

        if (! Schema::hasTable('orders')) {
            Schema::create('orders', function (Blueprint $table) {
                $table->id();
                $table->foreignId('branch_id')->constrained()->cascadeOnDelete();
                $table->foreignId('table_session_id')->constrained()->restrictOnDelete();
                $table->foreignId('dining_table_id')->constrained()->restrictOnDelete();
                $table->foreignId('customer_id')->nullable()->constrained()->nullOnDelete();
                $table->string('guest_name', 120)->nullable();
                $table->string('guest_email', 190)->nullable();
                $table->string('guest_phone', 30)->nullable();
                $table->string('order_no', 30);
                $table->char('tracking_token', 40)->unique();
                $table->char('idempotency_key', 36);
                $table->string('source', 20)->default('qr');
                $table->foreignId('placed_by')->nullable()->constrained('users')->nullOnDelete();
                $table->string('status', 20)->default('pending')->index();
                $table->string('note', 500)->nullable();
                $table->decimal('subtotal', 12, 2)->default(0);
                $table->string('cancel_reason')->nullable();
                $table->foreignId('cancelled_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('placed_at')->useCurrent();
                $table->timestamp('accepted_at')->nullable();
                $table->timestamp('preparing_at')->nullable();
                $table->timestamp('ready_at')->nullable();
                $table->timestamp('served_at')->nullable();
                $table->timestamp('completed_at')->nullable();
                $table->timestamp('cancelled_at')->nullable();
                $table->timestamps();
                $table->unique(['branch_id', 'order_no']);
                $table->unique(['table_session_id', 'idempotency_key']);
            });
        }

        if (! Schema::hasTable('bills')) {
            Schema::create('bills', function (Blueprint $table) {
                $table->id();
                $table->foreignId('branch_id')->constrained()->cascadeOnDelete();
                $table->foreignId('table_session_id')->constrained()->restrictOnDelete();
                $table->string('bill_no', 30);
                $table->decimal('subtotal', 12, 2)->default(0);
                $table->decimal('discount_amount', 12, 2)->default(0);
                $table->decimal('vat_percent', 5, 2)->default(0);
                $table->decimal('vat_amount', 12, 2)->default(0);
                $table->decimal('service_percent', 5, 2)->default(0);
                $table->decimal('service_amount', 12, 2)->default(0);
                $table->decimal('grand_total', 12, 2)->default(0);
                $table->decimal('paid_amount', 12, 2)->default(0);
                $table->string('status', 20)->default('unpaid');
                $table->timestamp('paid_at')->nullable();
                $table->timestamps();
                $table->unique(['branch_id', 'bill_no']);
            });
        }

        if (! Schema::hasTable('bill_orders')) {
            Schema::create('bill_orders', function (Blueprint $table) {
                $table->foreignId('bill_id')->constrained()->cascadeOnDelete();
                $table->foreignId('order_id')->unique()->constrained()->cascadeOnDelete();
                $table->primary(['bill_id', 'order_id']);
            });
        }

        if (! Schema::hasTable('payments')) {
            Schema::create('payments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('bill_id')->constrained()->cascadeOnDelete();
                $table->string('method', 20);
                $table->decimal('amount', 12, 2);
                $table->string('transaction_ref', 100)->nullable();
                $table->foreignId('received_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('paid_at')->useCurrent();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('ingredients')) {
            Schema::create('ingredients', function (Blueprint $table) {
                $table->id();
                $table->foreignId('restaurant_id')->constrained()->cascadeOnDelete();
                $table->string('name', 120);
                $table->string('unit', 8)->default('g');
                $table->boolean('is_active')->default(true);
                $table->timestamps();
                $table->unique(['restaurant_id', 'name']);
            });
        }

        if (! Schema::hasTable('branch_stocks')) {
            Schema::create('branch_stocks', function (Blueprint $table) {
                $table->id();
                $table->foreignId('branch_id')->constrained()->cascadeOnDelete();
                $table->foreignId('ingredient_id')->constrained()->cascadeOnDelete();
                $table->decimal('quantity', 14, 3)->default(0);
                $table->decimal('low_stock_threshold', 14, 3)->default(0);
                $table->timestamp('updated_at')->nullable();
                $table->unique(['branch_id', 'ingredient_id']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('bill_orders');
        Schema::dropIfExists('payments');
        Schema::dropIfExists('bills');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('branch_stocks');
        Schema::dropIfExists('ingredients');
        Schema::dropIfExists('branch_menu_items');
        Schema::dropIfExists('menu_items');
        Schema::dropIfExists('item_variants');
        Schema::dropIfExists('categories');
        Schema::dropIfExists('table_sessions');
        Schema::dropIfExists('dining_tables');
        Schema::dropIfExists('stations');
    }
};
