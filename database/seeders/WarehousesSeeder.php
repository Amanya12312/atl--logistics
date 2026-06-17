<?php

namespace Database\Seeders;

use App\Models\Warehouse;
use App\Models\City;
use Illuminate\Database\Seeder;

class WarehousesSeeder extends Seeder
{
    public function run(): void
    {
        $cities = City::all();

        if ($cities->isEmpty()) {
            return;
        }

        // Главный склад в первом городе
        Warehouse::create([
            'name' => 'Главный склад',
            'city_id' => $cities->first()->id,
            'region_id' => $cities->first()->region_id,
            'address' => 'ул. Центральная, 1',
            'is_main' => true,
        ]);

        // Дополнительные склады
        foreach ($cities->take(3) as $city) {
            Warehouse::create([
                'name' => 'Склад в ' . $city->name,
                'city_id' => $city->id,
                'region_id' => $city->region_id,
                'address' => 'ул. Складская, ' . rand(1, 100),
                'is_main' => false,
            ]);
        }
    }
}