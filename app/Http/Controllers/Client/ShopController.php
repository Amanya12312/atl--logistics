<?php
namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ShopController extends Controller
{
    public function index(Request $request)
    {
         /** @var \App\Models\User $user */

        $user = Auth::user();
        $warehouseId = session('warehouse_id');
        $query = Product::with('category')->where('is_active', true);

        // ... твои фильтры (search, category, price) остаются без изменений ...
        if ($request->filled('search')) { $query->where('name', 'like', '%' . $request->search . '%'); }
        if ($request->filled('category')) {
            $categoryId = $request->category;
            $category = Category::find($categoryId);
            
            // Если категория имеет подкатегории, включаем их в фильтр
            if ($category && $category->children()->exists()) {
                $categoryIds = [$categoryId];
                $categoryIds = array_merge($categoryIds, $category->children()->pluck('id')->toArray());
                $query->whereIn('category_id', $categoryIds);
            } else {
                $query->where('category_id', $categoryId);
            }
        }
        if ($request->filled('price_from')) { $query->where('price', '>=', $request->price_from); }
        if ($request->filled('price_to')) { $query->where('price', '<=', $request->price_to); }

        match($request->sort) {
            'price_asc'  => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            'newest'     => $query->latest(),
            default      => $query->orderBy('name'),
        };

        $products = $query->paginate(12);

        // Магия тут: собираем ID товаров, которые уже достигли лимита в корзине юзера
        $limitedProductIds = [];
        if (Auth::check()) {
            $limitedProductIds = $user->cartItems()
                ->where('warehouse_id', $warehouseId ?: 1)
                ->join('products', 'cart_items.product_id', '=', 'products.id')
                ->whereRaw('cart_items.quantity >= products.min_quantity')
                ->pluck('product_id')
                ->toArray();
        }

        $categories = Category::whereNull('parent_id')->with('children')->get();

        return view('client.shop.index', compact('products', 'categories', 'limitedProductIds'));
    }

    public function show(Product $product): \Illuminate\View\View
    {
         /** @var \App\Models\User $user */

        $user = Auth::user();
        $warehouseId = session('warehouse_id');
        
        // Если склад не выбран в сессии, берем главный из БД
        if (!$warehouseId) {
            $mainWarehouse = \App\Models\Warehouse::where('is_main', true)->first();
            $warehouseId = $mainWarehouse?->id ?? 1;
        }
        
        $available = 0;
        $available = $product->warehouseStocks()
            ->where('warehouse_id', $warehouseId)
            ->selectRaw('(quantity - reserved) as available')
            ->value('available') ?? 0;

        // Проверяем лимит для конкретного товара
        $isLimited = false;
        if (Auth::check()) {
            $cartItem = $user->cartItems()
                ->where('product_id', $product->id)
                ->where('warehouse_id', $warehouseId ?: 1)
                ->first();
            
            $isLimited = $cartItem && $cartItem->quantity >= ($product->min_quantity ?: 1);
        }

        return view('client.shop.show', compact('product', 'available', 'isLimited'));
    }
}