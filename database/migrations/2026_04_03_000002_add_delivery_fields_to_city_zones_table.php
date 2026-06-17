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
        Schema::table('city_zones', function (Blueprint $table) {
            $table->integer('delivery_days')->default(1)->after('city_id');
            $table->decimal('delivery_cost', 10, 2)->default(0)->after('delivery_days');
            $table->string('zip_code')->nullable()->after('delivery_cost');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('city_zones', function (Blueprint $table) {
            $table->dropColumn(['delivery_days', 'delivery_cost', 'zip_code']);
        });
    }
};