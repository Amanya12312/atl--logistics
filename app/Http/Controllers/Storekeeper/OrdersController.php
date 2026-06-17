<?php
namespace App\Http\Controllers\Storekeeper;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\InventoryIssue;
use App\Models\Warehouse;
use App\Models\WarehouseStock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrdersController extends Controller
{
    public function index()
    {
        $warehouse = Auth::user()->storekeeper->warehouse ?? Warehouse::first();

        // Показываем то, что нужно собрать (pending) и то, что уже в процессе (picking)
        $orders = Order::whereHas('items', function($q) use ($warehouse) {
                $q->where('warehouse_id', $warehouse->id);
            })
            ->whereIn('status', ['pending', 'picking']) 
            ->orderBy('created_at', 'asc')
            ->paginate(15);

        return view('storekeeper.orders.index', compact('orders', 'warehouse'));
    }

    public function show($id)
    {
        $warehouse = Auth::user()->storekeeper->warehouse ?? Warehouse::first();

        $order = Order::with(['items' => function($q) use ($warehouse) {
            $q->where('warehouse_id', $warehouse->id)->with('product');
        }, 'user', 'delivery'])->findOrFail($id);

        return view('storekeeper.orders.show', compact('order', 'warehouse'));
    }

    // НОВЫЙ МЕТОД: Кладовщик нажимает "Взять в работу"
    public function startPicking($id)
    {
        $order = Order::findOrFail($id);
        
        if ($order->status === 'pending') {
            $order->update(['status' => 'picking']);
        }

        return redirect()->route('storekeeper.orders.show', $id)
            ->with('info', 'Статус заказа изменен на "Сборка"');
    }

    public function complete(Request $request, $id)
    {
        $order = Order::with(['items', 'delivery'])->findOrFail($id);

        DB::transaction(function () use ($order) {
            // МЫ НЕ СПИСЫВАЕМ QUANTITY ТУТ! 
            // Товар остается в RESERVED, пока курьер не доставит его.
            
            // 1. Статус заказа -> Отправлен (значит собран и ждет курьера)
            $order->update(['status' => 'shipped']);

            // 2. Доставка остается pending (значит ищет курьера на бирже)
            if ($order->delivery) {
                $order->delivery->update([
                    'status' => 'pending', 
                    'notes'  => $order->delivery->notes . " | Сборка завершена: " . now()->format('H:i'),
                ]);
            }
        });

        return redirect()->route('storekeeper.orders.index')
            ->with('success', 'Заказ собран и готов к выдаче курьеру!');
    }

    public function reportIssue(Request $request, $id)
    {
        $warehouseId = Auth::user()->storekeeper->warehouse_id ?? Warehouse::value('id');
        $order = Order::with('items')->findOrFail($id);

        $firstProductId = $order->items->first()?->product_id;
        
        DB::transaction(function () use ($request, $order, $warehouseId, $firstProductId) {
            // 1. Создаем инцидент (status ставим 'pending' или какой у тебя в базе для новых проблем)
            InventoryIssue::create([
                'order_id'     => $order->id,
                'warehouse_id' => $warehouseId,
                'product_id'   => $firstProductId,
                'reason'       => $request->reason ?? 'missing',
                'comment'      => $request->comment,
                'status'       => 'open' 
            ]);

            // 2. Снимаем только резервы, так как товар мы не списывали физически
            foreach ($order->items as $item) {
                WarehouseStock::where('warehouse_id', $warehouseId)
                    ->where('product_id', $item->product_id)
                    ->decrement('reserved', $item->quantity);
            }

            // 3. Статус заказа -> На удержании
            $order->update(['status' => 'on_hold']);
            
            if ($order->delivery) {
                $order->delivery->update(['status' => 'failed']);
            }
        });

        return redirect()->route('storekeeper.orders.index')
            ->with('warning', 'Заказ приостановлен из-за нехватки товара.');
    }
}