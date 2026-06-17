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
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['shipping_address', 'city']);
            $table->foreignId('address_id')->nullable()->constrained('user_addresses')->after('user_id');
            $table->foreignId('zone_id')->nullable()->constrained('city_zones')->after('address_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['address_id', 'zone_id']);
            $table->dropColumn(['address_id', 'zone_id']);
            $table->string('shipping_address')->nullable()->after('user_id');
            $table->string('city')->nullable()->after('shipping_address');
        });
    }
};