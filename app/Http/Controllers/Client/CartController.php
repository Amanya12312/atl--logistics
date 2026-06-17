<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{

   public function index()
{
    /** @var \App\Models\User $user */
    $user = Auth::user();
    
    // Подгружаем корзину вместе с продуктами и их остатками одним запросом
    $cartItems = $user->cartItems()->with([
        'product.warehouseStocks', 
        'warehouse'
    ])->get();

    $warehouses = Warehouse::with('city')->get();
    
    // Определяем текущий склад из сессии или по первому товару
    $selectedWarehouse = session('warehouse_id')
        ? Warehouse::with('city')->find(session('warehouse_id'))
        : $cartItems->first()?->warehouse;

    return view('client.cart.index', compact('cartItems', 'warehouses', 'selectedWarehouse'));
}

    public function setLocation(Request $request)
{
    $request->validate([
        'warehouse_id' => 'required|exists:warehouses,id',
    ]);

    session(['warehouse_id' => $request->warehouse_id]);

    /** @var \App\Models\User $user */
    $user = Auth::user();

    // Удаляем товары из других складов
    $user->cartItems()
        ->where('warehouse_id', '!=', $request->warehouse_id)
        ->delete();

    // Проверяем наличие оставшихся товаров на выбранном складе
    $cartItems = $user->cartItems()->with(['product.warehouseStocks'])->get();

    $availability = $cartItems->map(function ($item) use ($request) {
        $stock = $item->product->warehouseStocks
            ->firstWhere('warehouse_id', $request->warehouse_id);

        $available = $stock ? ($stock->quantity - $stock->reserved) : 0;

        return [
            'product_id' => $item->product_id,
            'product_name' => $item->product->name,
            'available' => $available,
            'in_stock' => $available >= $item->quantity,
        ];
    });

    return response()->json([
        'message' => 'Склад выбран',
        'availability' => $availability,
    ]);
}

public function add(Request $request, Product $product)
{
        /** @var \App\Models\User $user */
    $user = Auth::user();

    $warehouseId = session('warehouse_id') ?: Warehouse::where('is_main', true)->value('id');
    $limit = $product->min_quantity ?: 1; // Берем лимит из БД

    $cartItem = CartItem::where([
        'user_id' => Auth::id(),
        'product_id' => $product->id,
        'warehouse_id' => $warehouseId,
    ])->first();

    if ($cartItem) {
        // ПРОВЕРКА: Если в корзине уже столько же или больше, чем min_quantity
        if ($cartItem->quantity >= $limit) {
            return response()->json([
                'message' => "Достигнут лимит для этого товара ({$limit} шт.)",
                'is_limited' => true,
                'cart_count' => $user->cartItems()->count()
            ], 422);
        }
        
        $cartItem->increment('quantity');
    } else {
        // Если товара еще нет — создаем 1 шт.
        CartItem::create([
            'user_id' => Auth::id(),
            'product_id' => $product->id,
            'warehouse_id' => $warehouseId,
            'quantity' => 1,
        ]);
    }

    $count = $user->cartItems()->count();

    return response()->json([
        'message' => 'Добавлено',
        'cart_count' => $count,
        // Проверяем после инкремента, не достигли ли мы лимита только что
        'is_limited' => ($cartItem ? $cartItem->fresh()->quantity : 1) >= $limit
    ]);
}
    public function count()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

    $count = Auth::check() 
        ? $user->cartItems()->count() 
        : 0;
    
    return response()->json(['count' => $count]);
    }

    public function update(Request $request, CartItem $cartItem)
    {
        if ($cartItem->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $cartItem->update(['quantity' => $request->quantity]);

        return response()->json(['message' => 'Количество обновлено']);
    }

    public function remove(CartItem $cartItem)
    {
        if ($cartItem->user_id !== Auth::id()) {
            abort(403);
        }

        $cartItem->delete();

        return response()->json(['message' => 'Товар удалён из корзины']);
    }
}