<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Warehouse;
use App\Models\Supplier;
use App\Models\Product;
use App\Models\SupplyOrder;
use App\Models\Category;

use Illuminate\Support\Facades\DB;

use App\Http\Requests\Admin\SupplyOrder\StoreSupplyOrderRequest;
use App\Http\Requests\Admin\SupplyOrder\UpdateSupplyOrderRequest;


class SupplyOrderController extends Controller
{
    public function index()
    {
        $orders = SupplyOrder::with(['supplier', 'warehouse'])->latest()->paginate(15);
        return view('admin.supply-orders.index', compact('orders'));
    }

    public function create()
    {
        $suppliers = Supplier::all();
        $products = Product::all();
        $warehouses = Warehouse::all();
        $categories = Category::orderBy('name')->get(['id', 'name']);
        return view('admin.supply-orders.create', compact('suppliers', 'products', 'warehouses', 'categories'));
    }

   public function store(StoreSupplyOrderRequest $request)
{
    $order = DB::transaction(function () use ($request) {
        $total = 0;
        $itemsData = [];

        foreach ($request->input('items', []) as $item) {
            if (empty($item['product_id']) || empty($item['quantity'])) continue;

            $price = !empty($item['price'])
                ? (float) $item['price']
                : Product::findOrFail($item['product_id'])->price;

            $itemsData[] = [
                'product_id' => $item['product_id'],
                'quantity'   => (int) $item['quantity'],
                'price'      => $price,
            ];

            $total += (int) $item['quantity'] * $price;
        }

        $order = SupplyOrder::create([
            'supplier_id'  => $request->supplier_id,
            'warehouse_id' => $request->warehouse_id,
            'order_date'   => $request->order_date,
            'expected_at'  => $request->expected_delivery,
            'status'       => $request->status,
            'total_amount' => $total,
        ]);

        $order->items()->createMany($itemsData);

        return $order; // ← возвращаем из транзакции
    });

    return redirect()
        ->route('admin.supply-orders.show', $order)
        ->with('success', 'Заказ у поставщика создан');
}
    public function show(SupplyOrder $supply_order)
    {
        $supply_order->load(['supplier', 'items.product', 'warehouse.city']);
        return view('admin.supply-orders.show', compact('supply_order'));
    }

    public function edit(SupplyOrder $supply_order)
    {
        $supply_order->load('items');
        $suppliers = Supplier::all();
        $products = Product::all();
        $warehouses = Warehouse::all();
        $categories = Category::orderBy('name')->get(['id', 'name']);
        return view('admin.supply-orders.edit', compact('supply_order', 'suppliers', 'products', 'warehouses', 'categories'));
    }

    public function update(UpdateSupplyOrderRequest $request, SupplyOrder $supply_order)
{
    DB::transaction(function () use ($request, $supply_order) {
        $total = 0;
        $itemsData = [];

        foreach ($request->input('items', []) as $item) {
            if (empty($item['product_id']) || empty($item['quantity'])) continue;

            $price = !empty($item['price'])
                ? (float) $item['price']
                : Product::findOrFail($item['product_id'])->price;

            $itemsData[] = [
                'product_id' => $item['product_id'],
                'quantity'   => (int) $item['quantity'],
                'price'      => $price,
            ];

            $total += (int) $item['quantity'] * $price;
        }

        $supply_order->update([
            'supplier_id'  => $request->supplier_id,
            'warehouse_id' => $request->warehouse_id,
            'order_date'   => $request->order_date,
            'expected_at'  => $request->expected_delivery,
            'status'       => $request->status,
            'total_amount' => $total,
        ]);

        $supply_order->items()->delete();
        $supply_order->items()->createMany($itemsData);
    });

    return redirect()
        ->route('admin.supply-orders.show', $supply_order)
        ->with('success', 'Заказ обновлён');
}

    public function destroy(SupplyOrder $supply_order)
    {
        $supply_order->items()->delete();
        $supply_order->delete();

        return redirect()
            ->route('admin.supply-orders.index')
            ->with('success', 'Заказ удалён');
    }
}
