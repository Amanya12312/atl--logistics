<?php

namespace App\Http\Controllers\Logist;

use App\Http\Controllers\Controller;
use App\Models\Delivery;
use Illuminate\Support\Facades\Auth;

class MapController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $logist = $user->logist;

        $deliveries = Delivery::where('warehouse_id', $logist->warehouse_id)
            ->whereIn('status', ['pending', 'assigned', 'picked_up', 'in_transit', 'delivered'])
            ->with(['order.address', 'order.zone', 'courier'])
            ->get();

        return view('logist.map.index', compact('deliveries'));
    }

    public function data()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $logist = $user->logist;

        $deliveries = Delivery::where('warehouse_id', $logist->warehouse_id)
            ->whereIn('status', ['pending', 'assigned', 'picked_up', 'in_transit', 'delivered'])
            ->with(['order.address', 'order.zone', 'courier.user'])
            ->get()
            ->map(function ($delivery) {
                $address = $delivery->order->address;
                
                // Дефолтные координаты Бишкека если нет адреса
                $lat = $address?->latitude ?? 42.8746;
                $lng = $address?->longitude ?? 74.5698;
                
                return [
                    'id' => $delivery->id,
                    'type' => 'Feature',
                    'geometry' => [
                        'type' => 'Point',
                        'coordinates' => [$lng, $lat],
                    ],
                    'properties' => [
                        'orderId' => $delivery->order->id,
                        'status' => $delivery->status,
                        'statusLabel' => $delivery->status_label,
                        'statusColor' => $delivery->status_color,
                        'zone' => $delivery->order->zone?->name ?? 'N/A',
                        'courier' => $delivery->courier?->user->name ?? 'Не назначен',
                        'address' => $address?->full_address ?? $delivery->address,
                        'phone' => $delivery->order->phone,
                    ]
                ];
            });

        return response()->json([
            'type' => 'FeatureCollection',
            'features' => $deliveries->values(),
        ]);
    }
}
