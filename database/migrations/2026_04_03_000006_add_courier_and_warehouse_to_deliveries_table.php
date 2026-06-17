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
        Schema::table('deliveries', function (Blueprint $table) {
            $table->foreignId('courier_id')->nullable()->constrained()->after('order_id');
            $table->foreignId('warehouse_id')->nullable()->constrained()->after('courier_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('deliveries', function (Blueprint $table) {
            $table->dropForeign(['courier_id', 'warehouse_id']);
            $table->dropColumn(['courier_id', 'warehouse_id']);
        });
    }
};