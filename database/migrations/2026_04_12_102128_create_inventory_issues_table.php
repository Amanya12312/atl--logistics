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
        Schema::create('inventory_issues', function (Blueprint $table) {
            $table->id();
            
            // Связи
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->foreignId('warehouse_id')->constrained()->onDelete('cascade');
            
            // Данные об инциденте
            $table->string('reason'); // 'missing' (не найден), 'damaged' (брак)
            $table->text('comment')->nullable(); // Подробности от кладовщика
            
            // Статус обработки менеджером (чтобы не потерять проблему)
            $table->string('status')->default('open'); // 'open', 'resolved', 'ignored'
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventory_issues');
    }
};
