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
        Schema::table('products', function (Blueprint $table) {
            $table->integer('quantity')->default(0);
            $table->string('image_url')->nullable();
            $table->string('sku')->unique();
            $table->integer('min_quantity')->default(0);
            $table->boolean('is_active')->default(true);

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {

             $table->dropUnique(['sku']); 

            $table->dropColumn(['quantity', 'image_url', 'sku', 'min_quantity', 'is_active']);
        });
    }
};
