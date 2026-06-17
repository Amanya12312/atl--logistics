<?php

namespace App\Http\Controllers\Storekeeper;

use App\Http\Controllers\Controller;
use App\Models\WarehouseStock;
use App\Models\Order;
use App\Models\SupplyOrder;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Получаем склад, к которому привязан текущий юзер
        $storekeeper = Auth::user()->storekeeper;

    if (!$storekeeper) {
        // Если это Админ или юзер без склада — берем первый склад из базы для теста
        $warehouse = \App\Models\Warehouse::first();
        
        // Если складов вообще нет в базе — кидаем ошибку, чтобы не лезть дальше
        if (!$warehouse) {
            return "В базе данных нет ни одного склада. Создай хотя бы один.";
        }
    } else {
        $warehouse = $storekeeper->warehouse;
    }

        // 2. Статистика по складу
        $totalItems = WarehouseStock::where('warehouse_id', $warehouse->id)->sum('quantity');
        
        // Товары с низким остатком (quantity <= min_quantity из таблицы products)
        $lowStockCount = WarehouseStock::join('products', 'warehouse_stocks.product_id', '=', 'products.id')
            ->where('warehouse_stocks.warehouse_id', $warehouse->id)
            ->whereRaw('warehouse_stocks.quantity <= products.min_quantity')
            ->count();

        // 3. Последние операции (смешиваем приходы и заказы)
        // Для примера возьмем последние 5 изменений остатков
        $recentStocks = WarehouseStock::with('product')
            ->where('warehouse_id', $warehouse->id)
            ->orderBy('updated_at', 'desc')
            ->take(5)
            ->get();

        // 4. Активные поставки (SupplyOrders)
        $pendingSupplies = SupplyOrder::where('warehouse_id', $warehouse->id)
            ->whereIn('status', ['sent', 'confirmed'])
            ->count();

        // 5. Заказы на сборку
        $pendingOrders = Order::whereHas('items', function($q) use ($warehouse) {
                $q->where('warehouse_id', $warehouse->id);
            })
            ->where('status', 'pending')
            ->count();

        return view('storekeeper.dashboard.index', compact(
            'warehouse', 
            'totalItems', 
            'lowStockCount', 
            'pendingSupplies', 
            'pendingOrders',
            'recentStocks'
        ));
    }
}