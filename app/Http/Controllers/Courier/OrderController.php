<?php

namespace App\Http\Controllers\Courier;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\DeliveryTracking;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function dashboard()
    {
        return view('courier.dashboard');
    }

    public function exchange()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $courier = $user->courier;

        // Биржа: только те, что в зоне курьера и имеют статус delivery 'pending'
        $orders = Order::with(['delivery', 'zone', 'items'])
            ->whereHas('delivery', fn($q) => $q->where('status', 'pending'))
            ->where('zone_id', $courier->zone_id)
            ->where('status', '!=', 'cancelled')
            ->orderByDesc('created_at')
            ->paginate(15);

        return view('courier.orders.exchange', compact('orders'));
    }

    public function take(Order $order)
{
    /** @var \App\Models\User $user */
    $user = Auth::user();
    $courier = $user->courier;

    $delivery = $order->delivery;
    
    if (!$delivery || $delivery->status !== 'pending' || $order->zone_id !== $courier->zone_id) {
        return redirect()->route('courier.orders.exchange')->with('error', 'Не удалось взять заказ');
    }

    DB::transaction(function () use ($delivery, $courier) {
        // 1. Привязываем курьера к доставке
        $delivery->update([
            'courier_id' => $courier->id,
            'status' => 'picked_up',
        ]);

        // 2. Создаем первую запись в трекинге
        // Статус 'in_transit' (В пути), так как курьер уже принял вызов
        DeliveryTracking::create([
            'delivery_id' => $delivery->id,
            'status'      => 'in_transit', 
            'location'    => $delivery->warehouse->name ?? 'Склад',
            'note'        => 'Курьер принял заказ и направляется на склад',
        ]);
    });

    return redirect()->route('courier.orders.my')->with('success', 'Заказ успешно принят!');
}

    public function myOrders()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $courier = $user->courier;

        $orders = Order::with(['delivery', 'zone', 'items', 'address'])
            ->whereHas('delivery', fn($q) => $q->where('courier_id', $courier->id)
                ->whereIn('status', ['assigned', 'picked_up']))
            ->orderByDesc('created_at')
            ->paginate(15);

        return view('courier.orders.my', compact('orders'));
    }

    public function updateStatus(Order $order, Request $request)
{
    $user = Auth::user();
    $courier = $user->courier;
    $delivery = $order->delivery;

    if (!$delivery || $delivery->courier_id !== $courier->id) {
        return redirect()->route('courier.orders.my')->with('error', 'Нет доступа');
    }

    $newStatus = $request->input('status');

    if ($newStatus === 'picked_up') {
        DB::transaction(function () use ($delivery) {
            $delivery->update(['status' => 'picked_up']);
            
            DeliveryTracking::updateOrCreate(
                ['delivery_id' => $delivery->id, 'status' => 'in_transit'],
                [
                    'status' => 'picked_up',
                    'location' => 'Склад',
                    'note' => 'Заказ забран курьером'
                ]
            );
        });
        return back()->with('success', 'Товар у вас');
    }

    if ($newStatus === 'delivered') {
        try {
            DB::transaction(function () use ($delivery, $order) {
                $delivery->update(['status' => 'delivered', 'delivered_at' => now()]);
                
                // Фиксим трекинг
                DeliveryTracking::create([
                    'delivery_id' => $delivery->id,
                    'status' => 'delivered',
                    'location' => 'У клиента',
                    'note' => 'Доставлено лично в руки'
                ]);

                $order->update(['status' => 'delivered']);

                foreach ($order->items as $item) {
                    DB::table('warehouse_stocks')
                        ->where('warehouse_id', $item->warehouse_id)
                        ->where('product_id', $item->product_id)
                        ->update([
                            'quantity' => DB::raw("MAX(quantity - {$item->quantity}, 0)"),
                            'reserved' => DB::raw("MAX(reserved - {$item->quantity}, 0)")
                        ]);
                }
            });
            return redirect()->route('courier.orders.my')->with('success', 'Доставлено!');
        } catch (\Exception $e) {
            return back()->with('error', 'Ошибка: ' . $e->getMessage());
        }
    }
}
}