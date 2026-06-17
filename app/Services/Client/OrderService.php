<?php
namespace App\Services\Client;

use App\Models\Order;
use App\Models\Delivery;
use App\Models\WarehouseStock;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class OrderService
{
    public function createOrder(array $data)
    {
        return DB::transaction(function () use ($data) {
            /** @var \App\Models\User $user */
            $user = Auth::user();
            $cartItems = $user->cartItems()->with(['product', 'warehouse'])->get();

            if ($cartItems->isEmpty()) throw new \Exception('Корзина пуста');

            $cartWarehouse = $cartItems->first()->warehouse;
            
            // Получаем адрес и сразу вытягиваем zone_id
            $address = $user->addresses()->findOrFail($data['address_id']);
            $totalAmount = 0;

            // ЭТАП 1: Валидация
            foreach ($cartItems as $cartItem) {
                $stock = WarehouseStock::where('warehouse_id', $cartWarehouse->id)
                    ->where('product_id', $cartItem->product_id)
                    ->first();

                $available = $stock ? ($stock->quantity - $stock->reserved) : 0;

                if (!$stock || $available < $cartItem->quantity) {
                    throw new \Exception("Недостаточно товара '{$cartItem->product->name}'");
                }
                $totalAmount += $cartItem->product->price * $cartItem->quantity;
            }

            // ЭТАП 2: Создание заказа (ДОБАВЛЕН zone_id)
            $order = Order::create([
                'user_id'      => Auth::id(),
                'status'       => 'pending',
                'total_amount' => $totalAmount,
                'address_id'   => $data['address_id'],
                'zone_id'      => $address->zone_id, // ВОТ ЭТО БЫЛО NULL! Теперь привязано к зоне.
                'phone'        => $data['phone'],
                'notes'        => $data['notes'] ?? null,
            ]);

            // ЭТАП 3: Позиции и РЕЗЕРВ
            foreach ($cartItems as $cartItem) {
                $order->items()->create([
                    'product_id'   => $cartItem->product_id,
                    'warehouse_id' => $cartWarehouse->id,
                    'quantity'     => $cartItem->quantity,
                    'price'        => $cartItem->product->price,
                ]);

                WarehouseStock::where('warehouse_id', $cartWarehouse->id)
                    ->where('product_id', $cartItem->product_id)
                    ->increment('reserved', $cartItem->quantity);
            }

            // ЭТАП 4: Создание доставки
            Delivery::create([
                'order_id'     => $order->id,
                'warehouse_id' => $cartWarehouse->id,
                'status'       => 'pending',
                'address'      => $address->full_address ?? $address->city . ', ' . $address->address, 
            ]);

            $user->cartItems()->delete();
            return $order;
        });
    }

    public function cancelOrder(Order $order)
    {
        DB::transaction(function () use ($order) {
            // Если отменяем, возвращаем только резерв (GREATEST защитит от минуса)
            if ($order->status !== 'delivered' && $order->status !== 'cancelled') {
                foreach ($order->items as $item) {
                    WarehouseStock::where('warehouse_id', $item->warehouse_id)
                        ->where('product_id', $item->product_id)
                        ->update([
                            'reserved' => DB::raw("GREATEST(reserved - {$item->quantity}, 0)")
                        ]);
                }
            }
            
            $order->update(['status' => 'cancelled']);
            if ($order->delivery) $order->delivery->update(['status' => 'failed']);
        });
    }
}