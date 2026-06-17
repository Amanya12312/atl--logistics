<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Product;
use App\Models\Warehouse;
use App\Models\WarehouseStock;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Получаем главный склад
        $mainWarehouse = Warehouse::where('is_main', true)->first();

        if (!$mainWarehouse) {
            // Если нет главного склада, создаем
            $city = \App\Models\City::first();
            if ($city) {
                $mainWarehouse = Warehouse::create([
                    'name' => 'Главный склад',
                    'city_id' => $city->id,
                    'region_id' => $city->region_id,
                    'address' => 'ул. Центральная, 1',
                    'is_main' => true,
                ]);
            }
        }

        if ($mainWarehouse) {
            // Переносим остатки из products в warehouse_stocks
            $products = Product::all();

            foreach ($products as $product) {
                $quantity = $product->quantity ?? 0;
                if ($quantity > 0) {
                    WarehouseStock::create([
                        'warehouse_id' => $mainWarehouse->id,
                        'product_id' => $product->id,
                        'quantity' => $quantity,
                        'reserved' => 0,
                    ]);
                }
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Восстановление данных из warehouse_stocks обратно в products
        $stocks = WarehouseStock::all();

        foreach ($stocks as $stock) {
            $product = $stock->product;
            if ($product) {
                $product->update(['quantity' => $stock->quantity]);
            }
        }
    }
};