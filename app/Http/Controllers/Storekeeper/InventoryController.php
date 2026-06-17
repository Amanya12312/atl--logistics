<?php
namespace App\Http\Controllers\Storekeeper;

use App\Http\Controllers\Controller;
use App\Models\Inventory;
use App\Models\WarehouseStock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class InventoryController extends Controller
{
    // Список всех проверок
    public function index() {
        $warehouseId = Auth::user()->storekeeper->warehouse_id;
        $inventories = Inventory::where('warehouse_id', $warehouseId)->latest()->paginate(10);
        return view('storekeeper.inventory.index', compact('inventories'));
    }

    /**
 * Отображение конкретной инвентаризации (черновика или завершенной)
 */
    public function show(Inventory $inventory)
    {
        // Жадная загрузка (eager loading), чтобы не делать по 100 запросов к базе
        // Подгружаем пункты инвентаризации, сами товары и их категории
        $inventory->load(['items.product.category']);

        return view('storekeeper.inventory.show', compact('inventory'));
    }

    // Создание новой проверки (POST)
    public function store() {
        $inventory = Inventory::create([
            'warehouse_id' => Auth::user()->storekeeper->warehouse_id,
            'user_id' => Auth::id(),
            'status' => 'draft',
        ]);

        // Сразу создаем связи для всех товаров, которые есть на складе сейчас
        $stocks = WarehouseStock::where('warehouse_id', $inventory->warehouse_id)->get();
        foreach ($stocks as $stock) {
            $inventory->items()->create([
                'product_id' => $stock->product_id,
                'system_quantity' => $stock->quantity, // Берем текущие данные (твои 1000 шт)
                'actual_quantity' => $stock->quantity,
                'difference' => 0
            ]);
        }

        return redirect()->route('storekeeper.inventory.show', $inventory);
    }

    // Сохранение введенных данных (PUT)
   public function update(Request $request, Inventory $inventory)
{
    // 1. Проверяем, что данные вообще пришли
    if (!$request->has('items')) {
        return back()->with('error', 'Нет данных для сохранения');
    }

    foreach ($request->items as $itemId => $data) {
        $item = $inventory->items()->find($itemId);
        if ($item) {
            $actual = (int)$data['actual'];
            // 2. ОБЯЗАТЕЛЬНО обновляем и факт, и разницу
            $item->update([
                'actual_quantity' => $actual,
                'difference'      => $actual - $item->system_quantity
            ]);
        }
    }

    return back()->with('success', 'Черновик обновлен');
}

    // Финализация (Обновление реального склада)
    public function complete(Inventory $inventory) {
        DB::transaction(function () use ($inventory) {
            foreach ($inventory->items as $item) {
                WarehouseStock::where('warehouse_id', $inventory->warehouse_id)
                    ->where('product_id', $item->product_id)
                    ->update(['quantity' => $item->actual_quantity]);
            }
            $inventory->update(['status' => 'completed']);
        });

        return redirect()->route('storekeeper.inventory.index')->with('success', 'Склад обновлен успешно!');
    }
    public function destroy(Inventory $inventory)
{
    // Удалять можно только черновики. 
    // Завершенные документы удалять запрещено для безопасности данных.
    if ($inventory->status !== 'draft') {
        return back()->with('error', 'Нельзя удалить проведенную инвентаризацию.');
    }

    $inventory->delete();

    return redirect()->route('storekeeper.inventory.index')->with('success', 'Черновик удален.');
}
}