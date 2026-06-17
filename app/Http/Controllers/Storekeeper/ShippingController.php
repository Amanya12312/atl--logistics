<?php

namespace App\Http\Controllers\Storekeeper;

use App\Http\Controllers\Controller;
use App\Models\Delivery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ShippingController extends Controller
{
    public function index()
{
    $warehouseId = Auth::user()->storekeeper->warehouse_id;

    // 1. Свободные (Биржа)
    $pending = Delivery::where('warehouse_id', $warehouseId)
        ->where('status', 'pending')
        ->whereHas('order', fn($q) => $q->where('status', 'shipped'))
        ->get();

    // 2. В пути К СКЛАДУ (Курьер назначен)
    $assigned = Delivery::where('warehouse_id', $warehouseId)
        ->where('status', 'assigned')
        ->with('courier')
        ?->get();

    // 3. Выдано (Уже у курьера, уехало со склада)
    // Показываем только свежие, например, за последние 24 часа
    $pickedUp = Delivery::where('warehouse_id', $warehouseId)
        ->whereIn('status', ['picked_up', 'in_transit'])
        ->where('updated_at', '>=', now()->subDay())
        ->with('courier')
        ->orderBy('updated_at', 'desc')
        ->get();

    return view('storekeeper.shipping.index', compact('pending', 'assigned', 'pickedUp'));
}

    /**
     * Сбросить курьера, если он не приехал.
     */
    public function resetCourier($id)
    {
        $delivery = Delivery::findOrFail($id);

        // Возвращаем статус на pending и удаляем курьера
        $delivery->update([
            'status' => 'pending',
            'courier_id' => null,
            'notes' => $delivery->notes . " | Курьер сброшен кладовщиком: " . now()->format('H:i')
        ]);

        return back()->with('warning', 'Курьер отвязан. Заказ снова доступен для всех курьеров.');
    }
}