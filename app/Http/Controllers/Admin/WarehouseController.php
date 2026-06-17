<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Warehouse;
use App\Models\City;
use App\Models\Region;
use App\Http\Requests\Admin\Warehouse\StoreWarehouseRequest;
use App\Http\Requests\Admin\Warehouse\UpdateWarehouseRequest;

class WarehouseController extends Controller
{
    public function index()
    {
        $warehouses = Warehouse::with(['city', 'region'])->latest()->paginate(15);
        return view('admin.warehouses.index', compact('warehouses'));
    }

    public function create()
    {
        $cities = City::all();
        $regions = Region::all();
        return view('admin.warehouses.create', compact('cities', 'regions'));
    }

    public function store(StoreWarehouseRequest $request)
    {
        $warehouse = Warehouse::create($request->validated());
        return redirect()
            ->route('admin.warehouses.index')
            ->with('success', 'Склад создан');
    }

    public function edit(Warehouse $warehouse)
    {
        $cities = City::all();
        $regions = Region::all();
        return view('admin.warehouses.edit', compact('warehouse', 'cities', 'regions'));
    }

    public function update(UpdateWarehouseRequest $request, Warehouse $warehouse)
    {
        $warehouse->update($request->validated());
        return redirect()
            ->route('admin.warehouses.index')
            ->with('success', 'Склад обновлён');
    }

    public function destroy(Warehouse $warehouse)
    {
        $warehouse->delete();
        return redirect()
            ->route('admin.warehouses.index')
            ->with('success', 'Склад удалён');
    }
}
