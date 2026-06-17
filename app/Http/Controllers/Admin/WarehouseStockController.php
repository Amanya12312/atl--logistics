<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WarehouseStock;
use App\Models\Warehouse;
use App\Models\Product;
use App\Http\Requests\Admin\WarehouseStock\StoreWarehouseStockRequest;
use App\Http\Requests\Admin\WarehouseStock\UpdateWarehouseStockRequest;

class WarehouseStockController extends Controller
{
    public function index()
    {
        $stocks = WarehouseStock::with(['warehouse', 'product'])->latest()->paginate(20);
        return view('admin.warehouse-stocks.index', compact('stocks'));
    }

    public function create()
    {
        $warehouses = Warehouse::all();
        $products = Product::all();
        return view('admin.warehouse-stocks.create', compact('warehouses', 'products'));
    }

    public function store(StoreWarehouseStockRequest $request)
    {
        $stock = WarehouseStock::create($request->validated());
        return redirect()
            ->route('admin.warehouse-stocks.index')
            ->with('success', 'Остаток создан');
    }

    public function edit(WarehouseStock $warehouse_stock)
    {
        $warehouses = Warehouse::all();
        $products = Product::all();
        return view('admin.warehouse-stocks.edit', compact('warehouse_stock', 'warehouses', 'products'));
    }

    public function update(UpdateWarehouseStockRequest $request, WarehouseStock $warehouse_stock)
    {
        $warehouse_stock->update($request->validated());
        return redirect()
            ->route('admin.warehouse-stocks.index')
            ->with('success', 'Остаток обновлён');
    }

    public function destroy(WarehouseStock $warehouse_stock)
    {
        $warehouse_stock->delete();
        return redirect()
            ->route('admin.warehouse-stocks.index')
            ->with('success', 'Остаток удалён');
    }
}
