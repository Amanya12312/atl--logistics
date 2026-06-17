<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Warehouse;
use App\Http\Requests\Client\Order\OrderRequest;
use App\Services\Client\OrderService;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
        public function checkout()
{
    /** @var \App\Models\User $user */
    $user = Auth::user();
    
    $selectedWarehouse = session('warehouse_id') 
        ? Warehouse::with('city.zones')->find(session('warehouse_id')) 
        : null;

    if (!$selectedWarehouse) {
        return redirect()->route('cart.index')->with('error', 'Выберите склад');
    }

    // Фильтруем адреса пользователя по городу склада
    $addresses = $user->addresses()
        ->where('city_id', $selectedWarehouse->city_id)
        ->with('zone')
        ->get();

    $cartItems = $user->cartItems()->with(['product.warehouseStocks'])->get();
    
    // Получаем зоны именно этого города для выпадающего списка
    $cityZones = $selectedWarehouse->city->zones; 
    $currentCityId = $selectedWarehouse->city_id;

    return view('client.orders.checkout', compact(
        'cartItems', 
        'addresses', 
        'selectedWarehouse', 
        'currentCityId', 
        'cityZones'
    ));
}
    // Страница со списком заказов (сервис не нужен)
    public function index() 
    {
        $orders = Order::where('user_id', Auth::id())
            ->with(['items.product', 'delivery', 'address', 'zone.city'])
            ->latest()
            ->paginate(10);

        return view('client.orders.index', compact('orders'));
    }

    // Создание заказа (инъекция сервиса в метод)
    public function store(OrderRequest $request, OrderService $orderService) 
    {
        $orderService->createOrder($request->validated());

        /** @var \App\Models\User $user */
        $user = Auth::user();
        $user->cartItems()->delete();

        return response()->json([
            'success' => true, 
            'message' => 'Заказ оформлен!'
        ]);
    }

    // Детали заказа
    public function show(Order $order) 
    {
        abort_if($order->user_id !== Auth::id(), 403);

        $order->load([
            'items.product',
            'delivery.tracking',
            'delivery.courier.user',
            'address.zone.city'
        ]);

        return view('client.orders.show', compact('order'));
    }

    // Отмена заказа (инъекция сервиса в метод)
    public function cancel(Order $order, OrderService $orderService) 
    {
        abort_if($order->user_id !== Auth::id(), 403);
        
        if (!in_array($order->status, ['pending', 'processing'])) {
            return back()->with('error', 'Нельзя отменить этот заказ.');
        }

        $orderService->cancelOrder($order);

        return back()->with('success', 'Заказ отменён.');
    }
}
