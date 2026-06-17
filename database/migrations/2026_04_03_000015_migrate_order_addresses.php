<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use App\Models\Order;
use App\Models\UserAddress;
use App\Models\CityZone;
use App\Models\City;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Перенос данных из orders.shipping_address в user_addresses
        $orders = DB::table('orders')->whereNotNull('shipping_address')->get();

        foreach ($orders as $order) {
            // Создаем адрес для пользователя, если его нет
            $address = UserAddress::firstOrCreate([
                'user_id' => $order->user_id,
                'address' => $order->shipping_address,
            ], [
                'city_id' => City::first()->id ?? null, // Заглушка
                'is_default' => false,
            ]);

            DB::table('orders')->where('id', $order->id)->update(['address_id' => $address->id]);
        }

        // Очистка старых полей будет в rollback, если нужно
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Восстановление данных, если нужно
        $orders = DB::table('orders')->whereNotNull('address_id')->get();

        foreach ($orders as $order) {
            $address = UserAddress::find($order->address_id);
            if ($address) {
                DB::table('orders')
                    ->where('id', $order->id)
                    ->update([
                        'shipping_address' => $address->address,
                        'city' => optional(City::find($address->city_id))->name,
                    ]);
            }
        }
    }
};