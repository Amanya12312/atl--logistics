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
        // Fix cart_items.warehouse_id
        Schema::table('cart_items', function (Blueprint $table) {
            $table->dropForeign(['warehouse_id']);
            $table->foreign('warehouse_id')->references('id')->on('warehouses')->cascadeOnDelete();
        });

        // Fix storekeepers.warehouse_id
        Schema::table('storekeepers', function (Blueprint $table) {
            $table->dropForeign(['warehouse_id']);
            $table->foreign('warehouse_id')->references('id')->on('warehouses')->cascadeOnDelete();
        });

        // Fix logists.warehouse_id
        Schema::table('logists', function (Blueprint $table) {
            $table->dropForeign(['warehouse_id']);
            $table->foreign('warehouse_id')->references('id')->on('warehouses')->cascadeOnDelete();
        });

        // Fix order_items.warehouse_id
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropForeign(['warehouse_id']);
            $table->foreign('warehouse_id')->references('id')->on('warehouses')->cascadeOnDelete();
        });

        // Fix deliveries.courier_id and warehouse_id
        Schema::table('deliveries', function (Blueprint $table) {
            $table->dropForeign(['courier_id']);
            $table->foreign('courier_id')->references('id')->on('couriers')->cascadeOnDelete();
            
            $table->dropForeign(['warehouse_id']);
            $table->foreign('warehouse_id')->references('id')->on('warehouses')->cascadeOnDelete();
        });

        // Fix supply_orders.warehouse_id
        Schema::table('supply_orders', function (Blueprint $table) {
            $table->dropForeign(['warehouse_id']);
            $table->foreign('warehouse_id')->references('id')->on('warehouses')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert cart_items.warehouse_id
        Schema::table('cart_items', function (Blueprint $table) {
            $table->dropForeign(['warehouse_id']);
            $table->foreign('warehouse_id')->references('id')->on('warehouses')->nullOnDelete();
        });

        // Revert storekeepers.warehouse_id
        Schema::table('storekeepers', function (Blueprint $table) {
            $table->dropForeign(['warehouse_id']);
            $table->foreign('warehouse_id')->references('id')->on('warehouses');
        });

        // Revert logists.warehouse_id
        Schema::table('logists', function (Blueprint $table) {
            $table->dropForeign(['warehouse_id']);
            $table->foreign('warehouse_id')->references('id')->on('warehouses');
        });

        // Revert order_items.warehouse_id
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropForeign(['warehouse_id']);
            $table->foreign('warehouse_id')->references('id')->on('warehouses');
        });

        // Revert deliveries.courier_id and warehouse_id
        Schema::table('deliveries', function (Blueprint $table) {
            $table->dropForeign(['courier_id']);
            $table->foreign('courier_id')->references('id')->on('couriers');
            
            $table->dropForeign(['warehouse_id']);
            $table->foreign('warehouse_id')->references('id')->on('warehouses');
        });

        // Revert supply_orders.warehouse_id
        Schema::table('supply_orders', function (Blueprint $table) {
            $table->dropForeign(['warehouse_id']);
            $table->foreign('warehouse_id')->references('id')->on('warehouses');
        });
    }
};
