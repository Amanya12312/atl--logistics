<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Delivery;
use App\Models\Order;
use App\Models\Courier;
use App\Models\Warehouse;
use App\Http\Requests\Admin\Delivery\StoreDeliveryRequest;
use App\Http\Requests\Admin\Delivery\UpdateDeliveryRequest;

class DeliveryController extends Controller
{
    public function index()
    {
        $deliveries = Delivery::with('order', 'courier', 'warehouse')->latest()->paginate(20);
        return view('admin.deliveries.index', compact('deliveries'));
    }

    public function create()
    {
        $orders = Order::where('status', 'processing')->orWhere('status', 'shipped')->get();
        $couriers = Courier::all();
        $warehouses = Warehouse::all();

        return view('admin.deliveries.create', compact('orders', 'couriers', 'warehouses'));
    }

    public function store(StoreDeliveryRequest $request)
    {
        Delivery::create($request->validated());

        return redirect()->route('admin.deliveries.index')->with('success', 'Доставка создана');
    }

    public function show(Delivery $delivery)
    {
        $delivery->load('order.user', 'courier.user', 'warehouse');

        return view('admin.deliveries.show', compact('delivery'));
    }

    public function edit(Delivery $delivery)
    {
        $orders = Order::where('status', 'processing')->orWhere('status', 'shipped')->get();
        $couriers = Courier::all();
        $warehouses = Warehouse::all();

        return view('admin.deliveries.edit', compact('delivery', 'orders', 'couriers', 'warehouses'));
    }

    public function update(UpdateDeliveryRequest $request, Delivery $delivery)
    {
        $delivery->update($request->validated());

        return redirect()->route('admin.deliveries.index')->with('success', 'Доставка обновлена');
    }

    public function destroy(Delivery $delivery)
    {
        $delivery->delete();
        return redirect()->route('admin.deliveries.index')->with('success', 'Доставка удалена');
    }
}
