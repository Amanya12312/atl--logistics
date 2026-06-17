<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Delivery;
use App\Models\Product;
use App\Models\Category;
use App\Models\Warehouse;
use App\Models\WarehouseStock;
use App\Models\Courier;
use App\Models\City;
use App\Models\CityZone;
use Faker\Factory as Faker;

class DashboardSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('ru_RU');
        
        $this->command->info('Запуск DashboardSeeder...');

        // ============ 1. СОЗДАНИЕ КАТЕГОРИЙ ============
        $this->command->info('Создание категорий...');
        $categories = [
            'Электроника',
            'Одежда',
            'Книги',
            'Спорт',
            'Дом и сад',
            'Косметика',
            'Игрушки',
            'Кухня',
        ];

        $categoryModels = [];
        foreach ($categories as $cat) {
            $categoryModels[] = Category::firstOrCreate(
                ['name' => $cat],
                ['name' => $cat]
            );
        }

        // ============ 2. СОЗДАНИЕ ПРОДУКТОВ ============
        $this->command->info('Создание продуктов...');
        
        $productNames = [
            'Смартфон Samsung Galaxy S24',
            'Ноутбук Dell XPS 15',
            'Беспроводные наушники Sony WH-1000XM5',
            'Умные часы Apple Watch Series 9',
            'Портативная колонка JBL Flip 6',
            'Планшет iPad Air',
            'Клавиатура механическая Corsair',
            'Мышь Logitech MX Master 3S',
            'Монитор LG UltraWide',
            'Вебкамера Razer Kiyo Pro',
            'Рубашка хлопковая премиум',
            'Джинсы классические',
            'Спортивные кроссовки',
            'Куртка зимняя',
            'Свитер кашемировый',
            'Python для начинающих',
            'Clean Code',
            'Design Patterns',
            'Агильная разработка',
            'Микросервисы',
            'Гантели 10 кг',
            'Коврик для йоги',
            'Скакалка спортивная',
            'Гиря 16 кг',
            'Беговая дорожка',
            'Садовый шланг 50м',
            'Газонокосилка электрическая',
            'Набор инструментов',
            'Грунт универсальный',
            'Семена помидоров',
        ];

        $products = [];
        foreach ($productNames as $index => $name) {
            $category = $categoryModels[$index % count($categoryModels)];
            $product = Product::firstOrCreate(
                ['name' => $name],
                [
                    'name' => $name,
                    'description' => $faker->paragraph(3),
                    'price' => $faker->randomFloat(2, 100, 50000),
                    'category_id' => $category->id,
                    'sku' => strtoupper($faker->unique()->bothify('??-###-??')),
                    'min_quantity' => $faker->numberBetween(1, 10),
                    'is_active' => true,
                ]
            );
            $products[] = $product;
        }

        // ============ 3. СОЗДАНИЕ СКЛАДОВ И ЗАПАСОВ ============
        $this->command->info('Создание складов и запасов...');
        
        $warehouses = Warehouse::all()->take(3);
        if ($warehouses->isEmpty()) {
            $warehouses = Warehouse::all()->take(3);
        }

        // Создаем запасы на складах
        foreach ($products as $product) {
            foreach ($warehouses as $warehouse) {
                WarehouseStock::updateOrCreate(
                    ['product_id' => $product->id, 'warehouse_id' => $warehouse->id],
                    [
                        'quantity' => $faker->numberBetween(5, 100),
                        'reserved' => $faker->numberBetween(0, 20),
                    ]
                );
            }
        }

        // ============ 4. СОЗДАНИЕ ПОЛЬЗОВАТЕЛЕЙ КЛИЕНТОВ ============
        $this->command->info('Создание клиентов...');
        
        $clients = [];
        for ($i = 0; $i < 20; $i++) {
            $client = User::firstOrCreate(
                ['email' => "client_{$i}@example.com"],
                [
                    'name' => $faker->name(),
                    'email' => "client_{$i}@example.com",
                    'password' => Hash::make('password'),
                    'phone' => $faker->phoneNumber(),
                    'role' => 'client',
                    'is_active' => true,
                ]
            );
            $clients[] = $client;
        }

        // ============ 5. СОЗДАНИЕ КУРЬЕРОВ ============
        $this->command->info('Создание курьеров...');
        
        $cities = City::all()->take(3);
        if ($cities->isEmpty()) {
            $cities = City::all();
        }
        
        $courierModels = [];
        $vehicleTypes = ['foot', 'bike', 'car'];
        
        for ($i = 0; $i < 5; $i++) {
            $courierUser = User::firstOrCreate(
                ['email' => "courier_{$i}@example.com"],
                [
                    'name' => "Курьер " . $faker->firstName(),
                    'email' => "courier_{$i}@example.com",
                    'password' => Hash::make('password'),
                    'phone' => $faker->phoneNumber(),
                    'role' => 'courier',
                    'is_active' => true,
                ]
            );
            
            $city = $cities->random();
            
            $courier = Courier::updateOrCreate(
                ['user_id' => $courierUser->id],
                [
                    'user_id' => $courierUser->id,
                    'city_id' => $city->id,
                    'zone_id' => null,
                    'vehicle_type' => $faker->randomElement($vehicleTypes),
                    'is_available' => true,
                ]
            );
            $courierModels[] = $courier;
        }

        // ============ 6. СОЗДАНИЕ ЗАКАЗОВ С РАЗЛИЧНЫМИ СТАТУСАМИ ============
        $this->command->info('Создание заказов...');
        
        $orderStatuses = ['pending', 'confirmed', 'picking', 'shipped', 'delivered', 'cancelled', 'on_hold'];

        for ($i = 0; $i < 300; $i++) {
            $status = $faker->randomElement($orderStatuses);
            $daysAgo = $faker->numberBetween(1, 180);
            
            // Распределение дат: недавние заказы получают бонус в вероятности
            if ($faker->boolean(40)) {
                $daysAgo = $faker->numberBetween(0, 7);
            }
            
            $createdAt = Carbon::now()->subDays($daysAgo)->subHours($faker->numberBetween(0, 23));
            
            $client = $faker->randomElement($clients);
            $warehouse = $faker->randomElement($warehouses);
            
            $order = Order::create([
                'user_id' => $client->id,
                'status' => $status,
                'total_amount' => 0,
                'address_id' => null,
                'zone_id' => null,
                'phone' => $client->phone ?? $faker->phoneNumber(),
                'notes' => $faker->boolean(30) ? $faker->sentence() : null,
                'created_at' => $createdAt,
                'updated_at' => $createdAt->copy()->addHours($faker->numberBetween(0, 48)),
            ]);

            // ============ СОЗДАНИЕ ПОЗИЦИЙ ЗАКАЗА ============
            $totalAmount = 0;
            $itemsCount = $faker->numberBetween(1, 5);
            
            for ($j = 0; $j < $itemsCount; $j++) {
                $product = $faker->randomElement($products);
                $quantity = $faker->numberBetween(1, 3);
                $price = $product->price;
                $itemTotal = $quantity * $price;
                $totalAmount += $itemTotal;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'price' => $price,
                    'warehouse_id' => $warehouse->id,
                ]);
            }

            // Обновляем общую сумму заказа
            $order->update(['total_amount' => $totalAmount]);

            // ============ СОЗДАНИЕ ДОСТАВКИ ============
            $deliveryStatuses = ['pending', 'assigned', 'picked_up', 'in_transit', 'delivered', 'failed'];
            
            // Доставка создается не для всех заказов
            if ($faker->boolean(80)) {
                $deliveryStatus = match ($status) {
                    'pending' => 'pending',
                    'confirmed' => 'pending',
                    'picking' => 'picked_up',
                    'shipped' => 'in_transit',
                    'delivered' => 'delivered',
                    'cancelled' => 'failed',
                    'on_hold' => 'assigned',
                    default => 'pending',
                };
                
                // Иногда добавляем случайность в статус доставки
                if ($faker->boolean(20)) {
                    $deliveryStatus = $faker->randomElement($deliveryStatuses);
                }

                $delivery = Delivery::create([
                    'order_id' => $order->id,
                    'tracking_number' => strtoupper($faker->bothify('??###???##??#')),
                    'status' => $deliveryStatus,
                    'carrier' => $faker->randomElement(['CDEK', 'DPD', 'PickPoint', 'Boxberry']),
                    'address' => $order->phone,
                    'warehouse_id' => $warehouse->id,
                    'courier_id' => $faker->boolean(60) ? $faker->randomElement($courierModels)->id : null,
                    'estimated_at' => $createdAt->copy()->addDays($faker->numberBetween(3, 10)),
                    'delivered_at' => $deliveryStatus === 'delivered' ? $createdAt->copy()->addDays($faker->numberBetween(1, 8)) : null,
                    'notes' => $faker->boolean(20) ? $faker->sentence() : null,
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt->copy()->addHours($faker->numberBetween(0, 72)),
                ]);
            }
        }

        $this->command->info("\n\nДашборд успешно заполнен синтетическими данными!");
        
        // ============ СТАТИСТИКА ============
        $this->command->info('📊 Статистика:');
        $this->command->info('   Клиентов: ' . User::where('role', 'client')->count());
        $this->command->info('   Курьеров: ' . User::where('role', 'courier')->count());
        $this->command->info('   Заказов: ' . Order::count());
        $this->command->info('   Доставок: ' . Delivery::count());
        $this->command->info('   Продуктов: ' . Product::count());
        $this->command->info('   Складов: ' . Warehouse::count());
    }
}
