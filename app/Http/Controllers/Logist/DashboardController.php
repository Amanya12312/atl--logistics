<?php

namespace App\Http\Controllers\Logist;

use App\Http\Controllers\Controller;
use App\Models\Delivery;
use App\Models\CityZone;
use App\Models\Courier;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $logist = $user->logist;

        // Инициализируем пустые данные
        $deliveryStats = collect();
        $zoneStatistics = collect();
        $activeDeliveries = collect();
        $courierKPI = collect();

        // Проверяем, существует ли профиль логиста
        if ($logist && $logist->warehouse_id) {
            // Статистика по статусам доставок на складе логиста
            $deliveryStats = Delivery::where('warehouse_id', $logist->warehouse_id)
                ->select('status', DB::raw('COUNT(*) as count'))
                ->groupBy('status')
                ->pluck('count', 'status');

            // Статистика по зонам
            $zoneStats = Delivery::where('warehouse_id', $logist->warehouse_id)
                ->with('order.zone')
                ->get()
                ->groupBy('order.zone_id')
                ->map(function ($deliveries) {
                    return [
                        'count' => $deliveries->count(),
                        'pending' => $deliveries->where('status', 'pending')->count(),
                        'assigned' => $deliveries->where('status', 'assigned')->count(),
                        'in_transit' => $deliveries->where('status', 'in_transit')->count(),
                        'delivered' => $deliveries->where('status', 'delivered')->count(),
                    ];
                });

            // Добавим информацию о зонах
            $zones = CityZone::whereIn('id', array_keys($zoneStats->toArray()))
                ->get()
                ->keyBy('id');

            $zoneStatistics = $zoneStats->map(function ($stats, $zoneId) use ($zones) {
                return [
                    'zone' => $zones[$zoneId] ?? null,
                    ...$stats,
                ];
            });

            // Активные доставки (в процессе и неассигнованные)
            $activeDeliveries = Delivery::where('warehouse_id', $logist->warehouse_id)
                ->whereIn('status', ['pending', 'assigned', 'picked_up', 'in_transit'])
                ->with(['order.user', 'order.address', 'order.zone', 'courier'])
                ->latest()
                ->paginate(15);

            // KPI курьеров по зонам
            $courierKPI = Courier::where('warehouse_id', $logist->warehouse_id)
                ->with('deliveries', 'zone')
                ->get()
                ->map(function ($courier) {
                    $deliveries = $courier->deliveries;
                    $completed = $deliveries->where('status', 'delivered')->count();
                    $total = $deliveries->count();
                    
                    return [
                        'courier' => $courier,
                        'zone' => $courier->zone,
                        'total_deliveries' => $total,
                        'completed' => $completed,
                        'in_progress' => $deliveries->whereIn('status', ['assigned', 'picked_up', 'in_transit'])->count(),
                        'failed' => $deliveries->where('status', 'failed')->count(),
                        'completion_rate' => $total > 0 ? round(($completed / $total) * 100, 1) : 0,
                    ];
                });
        }

        return view('logist.dashboard', compact(
            'deliveryStats',
            'zoneStatistics',
            'activeDeliveries',
            'courierKPI'
        ));
    }
}
