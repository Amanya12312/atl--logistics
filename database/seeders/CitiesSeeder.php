<?php

namespace Database\Seeders;

use App\Models\Region;
use App\Models\City;
use App\Models\CityZone;
use Illuminate\Database\Seeder;

class CitiesSeeder extends Seeder
{
    public function run(): void
    {
        // Создаем регионы
        $regions = [
            ['name' => 'Бишкек'],
            ['name' => 'Чуйская область'],
            ['name' => 'Иссык-Кульская область'],
            ['name' => 'Нарынская область'],
            ['name' => 'Джалал-Абадская область'],
            ['name' => 'Ошская область'],
            ['name' => 'Баткен область'],
        ];

        foreach ($regions as $regionData) {
            Region::create($regionData);
        }

        // Создаем города
        $bishkekRegion = Region::where('name', 'Бишкек')->first();
        $chuuRegion = Region::where('name', 'Чуйская область')->first();
        $issykRegion = Region::where('name', 'Иссык-Кульская область')->first();
        $oshRegion = Region::where('name', 'Ошская область')->first();

        $cities = [
            ['name' => 'Бишкек', 'region_id' => $bishkekRegion->id],
            ['name' => 'Токмок', 'region_id' => $chuuRegion->id],
            ['name' => 'Кара-Балта', 'region_id' => $chuuRegion->id],
            ['name' => 'Каракол', 'region_id' => $issykRegion->id],
            ['name' => 'Ош', 'region_id' => $oshRegion->id],
        ];

        foreach ($cities as $cityData) {
            City::create($cityData);
        }

        // Создаем зоны доставки для городов
        foreach (City::all() as $city) {
            for ($i = 1; $i <= 3; $i++) {
                CityZone::create([
                    'city_id' => $city->id,
                    'name' => 'Зона ' . $i . ' - ' . $city->name,
                    'delivery_cost' => rand(50, 200),
                    'delivery_days' => rand(1, 3),
                ]);
            }
        }
    }
}
