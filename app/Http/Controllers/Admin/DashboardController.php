<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Product;
use App\Models\Order;
use App\Models\Delivery;
use App\Models\WarehouseStock;
use App\Models\Logist;
use App\Models\Storekeeper;
use App\Models\Courier;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'users'        => User::where('role', 'user')->count(),
            'products'     => Product::where('is_active', true)->count(),
            'logists'      => Logist::count(),
            'storekeepers' => Storekeeper::count(),
            'couriers'     => Courier::where('is_available', true)->count(),
            'orders_total'   => Order::count(),
            'orders_pending' => Order::where('status', 'pending')->count(),
            'orders_today'   => Order::whereDate('created_at', today())->count(),
            'low_stock' => WarehouseStock::join('products', 'warehouse_stocks.product_id', '=', 'products.id')
                ->whereRaw('warehouse_stocks.quantity - warehouse_stocks.reserved <= products.min_quantity')
                ->count(),
            'deliveries_active' => Delivery::whereIn('status', ['assigned', 'picked_up', 'in_transit'])->count(),
        ];

        $recentOrders = Order::with(['user', 'delivery'])->latest()->limit(8)->get();

        $lowStockProducts = WarehouseStock::with(['product', 'warehouse.city'])
            ->join('products', 'warehouse_stocks.product_id', '=', 'products.id')
            ->whereRaw('warehouse_stocks.quantity - warehouse_stocks.reserved <= products.min_quantity')
            ->where('products.is_active', true)
            ->select('warehouse_stocks.*')
            ->limit(6)->get();

        // График продаж за 7 дней
        $salesChart = Order::select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('COUNT(*) as orders'),
                DB::raw('SUM(total_amount) as revenue')
            )
            ->where('created_at', '>=', now()->subDays(6)->startOfDay())
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->keyBy('date');

        $salesLabels = [];
        $salesOrders = [];
        $salesRevenue = [];
        for ($i = 6; $i >= 0; $i--) {
            $date  = now()->subDays($i)->format('Y-m-d');
            $salesLabels[]  = now()->subDays($i)->format('d.m');
            $salesOrders[]  = $salesChart[$date]->orders ?? 0;
            $salesRevenue[] = $salesChart[$date]->revenue ?? 0;
        }

        // Статусы доставок
        $deliveryStats = Delivery::select('status', DB::raw('COUNT(*) as count'))
            ->groupBy('status')->get();
        $deliveryLabels = [];
        $deliveryCounts = [];
        $statusNames = [
            'pending'    => 'Ожидает',
            'assigned'   => 'Назначен',
            'picked_up'  => 'Забран',
            'in_transit' => 'В пути',
            'delivered'  => 'Доставлен',
            'failed'     => 'Ошибка',
            'cancelled'  => 'Отменён',
        ];
        foreach ($deliveryStats as $stat) {
            $deliveryLabels[] = $statusNames[$stat->status] ?? $stat->status;
            $deliveryCounts[] = $stat->count;
        }

        // Топ-5 товаров
        $topProducts = DB::table('order_items')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->select('products.name', DB::raw('SUM(order_items.quantity) as total_qty'))
            ->groupBy('products.id', 'products.name')
            ->orderByDesc('total_qty')
            ->limit(5)->get();

        // Среднее время доставки
        $avgDeliveryTime = Delivery::where('status', 'delivered')
            ->whereNotNull('delivered_at')
            ->get()
            ->avg(function($delivery) {
                return $delivery->delivered_at->diffInHours($delivery->created_at);
            });

        $deliveredCount = Delivery::where('status', 'delivered')->count();
        $totalOrders    = $stats['orders_total'];
        $successPercent = $totalOrders > 0 ? round($deliveredCount / $totalOrders * 100) : 0;

        return view('admin.dashboard.index', compact(
            'stats', 'recentOrders', 'lowStockProducts',
            'salesLabels', 'salesOrders', 'salesRevenue',
            'deliveryLabels', 'deliveryCounts',
            'topProducts', 'avgDeliveryTime', 'successPercent'
        ));
    }
}