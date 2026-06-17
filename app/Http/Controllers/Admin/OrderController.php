<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        // Загружаем заказы с нужными связями
        $orders = Order::with(['user', 'address.city', 'address.zone', 'zone.city'])->latest()->paginate(15);
        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        // Загружаем полную информацию о заказе
        $order->load(['user', 'items.product', 'address.city', 'address.zone', 'zone.city', 'delivery']);
        return view('admin.orders.show', compact('order'));
    }

   public function destroy(Order $order)
{
    DB::transaction(function () use ($order) {
        // 1. Проверяем, нужно ли возвращать резерв
        // (Возвращаем только если заказ не отменен ранее и не доставлен)
        if ($order->status !== 'cancelled' && $order->status !== 'delivered') {
            foreach ($order->items as $item) {
                \App\Models\WarehouseStock::where('warehouse_id', $item->warehouse_id)
                    ->where('product_id', $item->product_id)
                    ->decrement('reserved', $item->quantity);
            }
        }

        // 2. Удаляем связанные записи доставки, если нужно (или они удалятся по каскаду)
        if ($order->delivery) {
            $order->delivery->delete();
        }

        // 3. Удаляем сам заказ
        $order->delete();
    });

    return back()->with('success', 'Заказ #'. $order->id .' и его резервы успешно удалены');
}
}