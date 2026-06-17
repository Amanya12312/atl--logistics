<?php

namespace Database\Seeders;

use App\Models\Supplier;
use Illuminate\Database\Seeder;

class SuppliersSeeder extends Seeder
{
    public function run(): void
    {
        $suppliers = [
            ['name' => 'ООО "ТехноПоставка"', 'contact' => 'Иванов Иван', 'phone' => '+7 (495) 123-45-67'],
            ['name' => 'ИП Петрова Анна', 'contact' => 'Петрова Анна', 'phone' => '+7 (812) 987-65-43'],
            ['name' => 'ЗАО "ЭлектроТрейд"', 'contact' => 'Сидоров Петр', 'phone' => '+7 (343) 555-12-34'],
            ['name' => 'ТОО "Азия Импорт"', 'contact' => 'Ким Джон', 'phone' => '+7 (383) 777-88-99'],
        ];

        foreach ($suppliers as $supplier) {
            Supplier::create($supplier);
        }
    }
}