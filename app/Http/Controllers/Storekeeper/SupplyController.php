<?php
namespace App\Http\Controllers\Storekeeper;

use App\Http\Controllers\Controller;
use App\Models\SupplyOrder;
use App\Models\WarehouseStock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class SupplyController extends Controller
{
    /**
     * Список поставок, относящихся к складу текущего кладовщика
     */
    public function index()
    {
        // Достаем склад текущего кладовщика
        $warehouseId = Auth::user()->storekeeper->warehouse_id;

        $supplies = SupplyOrder::with(['supplier', 'warehouse'])
            ->where('warehouse_id', $warehouseId)
            ->whereIn('status', ['sent', 'confirmed', 'received']) // Черновики кладовщику не интересны
            ->latest()
            ->paginate(15);

        return view('storekeeper.supplies.index', compact('supplies'));
    }

    /**
     * Просмотр состава поставки перед приёмкой
     */
    public function show(SupplyOrder $supply)
    {
        $this->authorizeWarehouse($supply);

        $supply->load(['items.product', 'supplier', 'warehouse']);
        
        return view('storekeeper.supplies.show', compact('supply'));
    }

    /**
     * Физическая приёмка товара на баланс склада
     */
    public function receive(SupplyOrder $supply)
    {
        $this->authorizeWarehouse($supply);

        if ($supply->status === 'received') {
            return back()->with('error', 'Эта поставка уже была принята ранее.');
        }

        if (!in_array($supply->status, ['sent', 'confirmed'])) {
            return back()->with('error', 'Нельзя принять поставку в текущем статусе.');
        }

        try {
            DB::transaction(function () use ($supply) {
                Log::info("Принимаем поставку #{$supply->id}, склад: {$supply->warehouse_id}");
                Log::info("Позиций в поставке: " . $supply->items->count());
                
                foreach ($supply->items as $item) {
                    Log::info("Обработка товара: {$item->product_id}, кол-во: {$item->quantity}");
                    
                    // Обновляем или создаем запись в WAREHOUSE_STOCKS
                    $stock = WarehouseStock::firstOrCreate(
                        [
                            'warehouse_id' => $supply->warehouse_id,
                            'product_id'   => $item->product_id,
                        ],
                        ['quantity' => 0, 'reserved' => 0]
                    );

                    $stock->increment('quantity', $item->quantity);
                    Log::info("Остаток обновлен: warehouse_stock_id={$stock->id}, новое кол-во: {$stock->quantity}");
                }

                // Переводим в финальный статус
                $supply->update([
                    'status' => 'received',
                    'updated_at' => now()
                ]);
                
                Log::info("Поставка #{$supply->id} успешно принята");
            });

            return redirect()->route('storekeeper.supplies.index')
                ->with('success', "Поставка #{$supply->id} успешно принята на склад.");

        } catch (\Exception $e) {
            Log::error("Ошибка при приёме поставки: " . $e->getMessage());
            return back()->with('error', 'Ошибка при обновлении остатков: ' . $e->getMessage());
        }
    }

    /**
     * Проверка, что кладовщик не лезет в поставки чужого склада
     */
    private function authorizeWarehouse(SupplyOrder $supply)
    {
        if ($supply->warehouse_id !== Auth::user()->storekeeper->warehouse_id) {
            abort(403, 'У вас нет доступа к поставкам этого склада.');
        }
    }
}