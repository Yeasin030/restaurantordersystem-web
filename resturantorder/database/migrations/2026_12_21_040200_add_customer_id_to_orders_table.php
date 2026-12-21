<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('orders') && ! Schema::hasColumn('orders', 'customer_id')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->foreignId('customer_id')->nullable()->constrained('customers')->nullOnDelete();
            });
        }

        foreach ([
            'guest_name' => fn (Blueprint $table) => $table->string('guest_name', 120)->nullable(),
            'guest_email' => fn (Blueprint $table) => $table->string('guest_email', 190)->nullable(),
            'guest_phone' => fn (Blueprint $table) => $table->string('guest_phone', 30)->nullable(),
        ] as $column => $definition) {
            if (Schema::hasTable('orders') && ! Schema::hasColumn('orders', $column)) {
                Schema::table('orders', $definition);
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('orders') && Schema::hasColumn('orders', 'customer_id')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->dropConstrainedForeignId('customer_id');
            });
        }

        foreach (['guest_name', 'guest_email', 'guest_phone'] as $column) {
            if (Schema::hasTable('orders') && Schema::hasColumn('orders', $column)) {
                Schema::table('orders', function (Blueprint $table) use ($column): void {
                    $table->dropColumn($column);
                });
            }
        }
    }
};
