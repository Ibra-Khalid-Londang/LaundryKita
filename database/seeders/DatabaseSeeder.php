<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(DeliveryAreaSeeder::class);
        foreach ([
            ['Cuci lipat', 'machine', 4000, 'kg', 'Cuci dan keringkan pakaian harian, lalu lipat rapi.'],
            ['Cuci setrika', 'suit', 7000, 'kg', 'Perawatan pakaian harian sampai siap digantung.'],
            ['Setrika saja', 'iron', 5000, 'kg', 'Rapikan pakaian bersih yang sudah kering.'],
            ['Cuci bedcover', 'carpet', 50000, 'pcs', 'Perawatan selimut tebal dan penutup tempat tidur.'],
        ] as [$name, $icon, $price, $unit, $description]) {
            Service::firstOrCreate(['service_name' => $name], compact('icon', 'price', 'unit', 'description'));
        }
    }
}
