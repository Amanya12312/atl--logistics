<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inventory;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index()
    {
        $inventories = Inventory::with(['warehouse', 'user'])
            ->latest()
            ->paginate(20);

        return view('admin.inventory.index', compact('inventories'));
    }

    // Просмотр деталей конкретной проверки
    public function show(Inventory $inventory)
    {
        // Подгружаем товары и считаем общую разницу
        $inventory->load(['items.product', 'warehouse', 'user']);
        
        return view('admin.inventory.show', compact('inventory'));
    }
}