<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('order_items')) {
            Schema::create('order_items', function (Blueprint $table) {
                $table->id();
                $table->foreignId('order_id')->constrained()->cascadeOnDelete();
                $table->foreignId('menu_item_id')->constrained()->restrictOnDelete();
                $table->foreignId('item_variant_id')->nullable()->constrained()->nullOnDelete();
                $table->foreignId('station_id')->nullable()->constrained()->nullOnDelete();
                $table->string('item_name', 150);
                $table->string('variant_name', 80)->nullable();
                $table->decimal('unit_price', 12, 2);
                $table->unsignedSmallInteger('qty')->default(1);
                $table->decimal('addons_total', 12, 2)->default(0);
                $table->decimal('line_total', 12, 2);
                $table->string('note')->nullable();
                $table->string('status', 20)->default('pending');
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('stock_movements')) {
            Schema::create('stock_movements', function (Blueprint $table) {
                $table->id();
                $table->foreignId('branch_id')->constrained()->cascadeOnDelete();
                $table->foreignId('ingredient_id')->constrained()->cascadeOnDelete();
                $table->string('type', 20);
                $table->decimal('quantity', 14, 3);
                $table->foreignId('order_item_id')->nullable()->constrained()->nullOnDelete();
                $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
                $table->string('note')->nullable();
                $table->timestamp('created_at')->useCurrent();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
        Schema::dropIfExists('order_items');
    }
};
