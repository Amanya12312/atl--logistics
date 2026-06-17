<?php

namespace App\Http\Controllers\Admin;

use App\Models\DeliveryTracking;
use App\Models\Delivery;
use App\Http\Requests\Admin\DeliveryTracking\UpdateDeliveryTrackingRequest;
use Illuminate\Routing\Controller;

class DeliveryTrackingController extends Controller
{
    public function index()
    {
        $trackings = DeliveryTracking::with('delivery.order', 'delivery.courier')
            ->latest()
            ->paginate(20);

        return view('admin.delivery-trackings.index', compact('trackings'));
    }
    public function show(DeliveryTracking $tracking)
{
    // Подгружаем всё, что нужно для страницы просмотра
    $tracking->load(['delivery.order', 'delivery.courier.user']);
    
    return view('admin.delivery-trackings.show', compact('tracking'));
}

    public function edit(DeliveryTracking $tracking)
    {
        $deliveries = Delivery::with('order', 'courier')
            ->get();

        return view('admin.delivery-trackings.edit', compact('tracking', 'deliveries'));
    }

    public function update(UpdateDeliveryTrackingRequest $request, DeliveryTracking $tracking)
    {
        $tracking->update($request->validated());

        return redirect()->route('admin.delivery-trackings.index')
            ->with('success', 'Отслеживание доставки обновлено');
    }

    public function destroy(DeliveryTracking $tracking)
    {
        $tracking->delete();

        return redirect()->route('admin.delivery-trackings.index')
            ->with('success', 'Отслеживание доставки удалено');
    }
}
