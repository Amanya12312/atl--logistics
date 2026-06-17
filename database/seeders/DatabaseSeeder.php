<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use App\Models\Courier;
use App\Models\Storekeeper;
use App\Models\Logist;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            CitiesSeeder::class,
            WarehousesSeeder::class,
            SuppliersSeeder::class,
            CategorySeeder::class,
            ProductSeeder::class,
            WarehouseStockSeeder::class,
            DashboardSeeder::class,
        ]);

        // Создаем тестовых пользователей разных ролей
        
        // Admin
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        // Storekeeper
        $storekeeper = User::factory()->create([
            'name' => 'Storekeeper User',
            'email' => 'storekeeper@example.com',
            'password' => bcrypt('password'),
            'role' => 'storekeeper',
            'is_active' => true,
        ]);
        
        Storekeeper::create([
            'user_id' => $storekeeper->id,
            'warehouse_id' => 1,
        ]);

        // Courier
        $courier = User::factory()->create([
            'name' => 'Courier User',
            'email' => 'courier@example.com',
            'password' => bcrypt('password'),
            'role' => 'courier',
            'is_active' => true,
        ]);
        
        Courier::create([
            'user_id' => $courier->id,
            'city_id' => 1,
            'vehicle_type' => 'car',
            'is_available' => true,
        ]);

        // Logist
        $logist = User::factory()->create([
            'name' => 'Logist User',
            'email' => 'logist@example.com',
            'password' => bcrypt('password'),
            'role' => 'logist',
            'is_active' => true,
        ]);
        
        Logist::create([
            'user_id' => $logist->id,
        ]);

        // Test client
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
            'role' => 'client',
            'is_active' => true,
        ]);
    }
}
