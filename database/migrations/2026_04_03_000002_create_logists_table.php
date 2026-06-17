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
        Schema::create('logists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            // За какой регион/склад отвечает логист
            $table->foreignId('region_id')->nullable()->constrained();
            $table->foreignId('warehouse_id')->nullable()->constrained();
            
            // Специализация
            $table->string('specialization')->nullable(); 
            // например: 'supply' (закупки), 'routing' (маршруты), 'analytics'
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('logists');
    }
};
