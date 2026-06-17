<?php
namespace App\Http\Controllers\Storekeeper;

use App\Http\Controllers\Controller;
use App\Models\Warehouse;
use App\Models\WarehouseStock;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StockController extends Controller
{
    public function index(Request $request)
    {
        $storekeeper = Auth::user()->storekeeper;

        if (!$storekeeper || !$storekeeper->warehouse) {
            $warehouse = Warehouse::first();
            if (!$warehouse) return "Склады не найдены.";
        } else {
            $warehouse = $storekeeper->warehouse;
        }

        $query = WarehouseStock::with(['product.category'])
            ->where('warehouse_id', $warehouse->id);

        if ($request->filled('search')) {
            $query->whereHas('product', function($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                  ->orWhere('sku', 'like', "%{$request->search}%");
            });
        }

        if ($request->filled('category')) {
            $query->whereHas('product', function($q) use ($request) {
                $q->where('category_id', $request->category);
            });
        }
        
        $stocks = $query->paginate(15);
        $categories = Category::all();

        // Вьюха теперь лежит в папке stock
        return view('storekeeper.stock.index', compact('stocks', 'categories', 'warehouse'));
    }
}