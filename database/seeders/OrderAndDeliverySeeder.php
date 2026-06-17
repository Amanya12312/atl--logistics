<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Delivery;
use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use Carbon\Carbon;
use Faker\Factory as Faker;
use Illuminate\Support\Facades\Hash;

class OrderAndDeliverySeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('ru_RU');

        // 1. Создаем базовые данные, если БД пустая
        if (User::where('role', 'client')->count() == 0) {
            User::insert([
                ['name' => 'Admin', 'email' => 'admin@todrive.com', 'password' => Hash::make('password'), 'role' => 'admin', 'is_active' => true],
                ['name' => 'Courier 1', 'email' => 'courier1@todrive.com', 'password' => Hash::make('password'), 'role' => 'courier', 'is_active' => true],
                ['name' => 'Courier 2', 'email' => 'courier2@todrive.com', 'password' => Hash::make('password'), 'role' => 'courier', 'is_active' => true],
                ['name' => 'Client 1', 'email' => 'client1@todrive.com', 'password' => Hash::make('password'), 'role' => 'client', 'is_active' => true],
                ['name' => 'Client 2', 'email' => 'client2@todrive.com', 'password' => Hash::make('password'), 'role' => 'client', 'is_active' => true],
            ]);
        }

        if (Product::count() == 0) {
            $category = Category::create(['name' => 'Электроника']);
            for ($i = 0; $i < 20; $i++) {
                Product::create([
                    'name' => $faker->catchPhrase(),
                    'description' => $faker->paragraph(),
                    'price' => $faker->randomFloat(2, 1000, 100000),
                    'category_id' => $category->id,
                    'is_active' => true,
                ]);
            }
        }

        $clients = User::where('role', 'client')->get();
        $couriers = User::where('role', 'courier')->get();
        $products = Product::all();

        // 2. Генерация 500 заказов
        $orderStatuses = ['pending', 'processing', 'shipped', 'delivered', 'cancelled'];
        $ordersToCreate = 500;
        
        $this->command->getOutput()->progressStart($ordersToCreate);

        for ($i = 0; $i < $ordersToCreate; $i++) {
            $date = Carbon::now()->subDays(rand(0, 180))->subMinutes(rand(0, 1440));
            $status = $faker->randomElement($orderStatuses);

            // Создаем заказ
            $order = Order::create([
                'user_id' => $clients->random()->id,
                'status' => $status,
                'total_amount' => 0, 
                'shipping_address' => $faker->streetAddress(),
                'city' => $faker->city(),
                'phone' => $faker->phoneNumber(),
                'notes' => $faker->boolean(30) ? $faker->realText(50) : null,
                'created_at' => $date,
                'updated_at' => $date,
            ]);

            $totalAmount = 0;
            $itemsCount = rand(1, 4);
            for ($j = 0; $j < $itemsCount; $j++) {
                $product = $products->random();
                $quantity = rand(1, 3);
                $price = $product->price;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'price' => $price,
                ]);

                $totalAmount += ($price * $quantity);
            }

            $order->update(['total_amount' => $totalAmount]);

            // 3. Логика генерации доставки
            if (in_array($status, ['shipped', 'delivered'])) {
                $deliveryStatus = 'assigned';
                $actualDelivery = null;

                if ($status === 'shipped') {
                    $deliveryStatus = $faker->randomElement(['picked_up', 'in_transit']);
                } elseif ($status === 'delivered') {
                    $deliveryStatus = 'delivered';
                    $actualDelivery = (clone $date)->addHours(rand(2, 48)); 
                }

                Delivery::create([
                    'order_id' => $order->id,
                    'courier_id' => $couriers->random()->id,
                    'status' => $deliveryStatus,
                    'estimated_delivery' => (clone $date)->addDays(1),
                    'actual_delivery' => $actualDelivery,
                    'created_at' => $date,
                    'updated_at' => $actualDelivery ?? $date,
                ]);
            }
            
            $this->command->getOutput()->progressAdvance();
        }
        
        $this->command->getOutput()->progressFinish();
        $this->command->info('Сгенерировано 500 заказов с историей доставок!');
    }
}