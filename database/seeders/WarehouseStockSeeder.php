<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Warehouse;
use App\Models\WarehouseStock;
use Illuminate\Database\Seeder;

class WarehouseStockSeeder extends Seeder
{
    public function run(): void
    {
        $warehouses = Warehouse::all();
        $products = Product::all();

        if ($warehouses->isEmpty() || $products->isEmpty()) {
            return;
        }

        foreach ($products as $product) {
            foreach ($warehouses as $warehouse) {
                // Проверяем, есть ли уже запись
                $exists = WarehouseStock::where('warehouse_id', $warehouse->id)
                    ->where('product_id', $product->id)
                    ->exists();

                if (!$exists) {
                    // Генерируем случайное количество товара: от 10 до 1000 штук
                    $quantity = rand(10, 1000);
                    
                    WarehouseStock::create([
                        'warehouse_id' => $warehouse->id,
                        'product_id' => $product->id,
                        'quantity' => $quantity,
                        'reserved' => 0,
                    ]);
                }
            }
        }
    }
}
