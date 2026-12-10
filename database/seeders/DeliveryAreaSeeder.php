<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DeliveryArea;

class DeliveryAreaSeeder extends Seeder
{
    public function run()
    {
        $areas = [
            // RING 1: Sangat Dekat (0-3 KM) - Ongkir Murah
            ['district' => 'Blang Mangat', 'area_name' => 'Buket Rata (Kampus PNL)', 'price' => 0],
            ['district' => 'Blang Mangat', 'area_name' => 'Mesjid Punteut', 'price' => 3000],
            ['district' => 'Blang Mangat', 'area_name' => 'Keude Punteut', 'price' => 3000],
            ['district' => 'Blang Mangat', 'area_name' => 'Blang Punteut', 'price' => 3000],
            ['district' => 'Blang Mangat', 'area_name' => 'Ulee Blang Mane', 'price' => 4000],
            ['district' => 'Muara Satu', 'area_name' => 'Blang Panyang', 'price' => 5000],

            // RING 2: Menengah (4-8 KM)
            ['district' => 'Blang Mangat', 'area_name' => 'Jeulikat', 'price' => 7000],
            ['district' => 'Blang Mangat', 'area_name' => 'Alue Lim', 'price' => 7000],
            ['district' => 'Muara Satu', 'area_name' => 'Batuphat Timur', 'price' => 8000],
            ['district' => 'Muara Satu', 'area_name' => 'Batuphat Barat', 'price' => 8000],
            ['district' => 'Muara Satu', 'area_name' => 'Blang Pulo', 'price' => 8000],
            ['district' => 'Muara Dua', 'area_name' => 'Paya Punteuet', 'price' => 8000], // Hati-hati beda dengan Punteut Blang Mangat
            
            // RING 3: Jauh tapi Masuk Radius (9-15 KM)
            ['district' => 'Muara Dua', 'area_name' => 'Cunda', 'price' => 10000],
            ['district' => 'Muara Dua', 'area_name' => 'Uteunkot', 'price' => 10000],
            ['district' => 'Muara Satu', 'area_name' => 'Paloh Punti', 'price' => 12000],
            ['district' => 'Dewantara', 'area_name' => 'Krueng Geukueh', 'price' => 15000],
            ['district' => 'Dewantara', 'area_name' => 'Tambon', 'price' => 15000],
        ];

        foreach ($areas as $area) {
            DeliveryArea::firstOrCreate(['district' => $area['district'], 'area_name' => $area['area_name']], ['price' => $area['price']]);
        }
    }
}
