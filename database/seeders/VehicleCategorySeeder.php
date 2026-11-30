<?php

namespace Database\Seeders;

use App\Models\VehicleCategory;
use Illuminate\Database\Seeder;

class VehicleCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Golongan I (Pejalan Kaki)'],
            ['name' => 'Golongan II (Motor < 500cc)'],
            ['name' => 'Golongan IV-A (Mobil Pribadi)'],
            ['name' => 'Golongan IV-B (Mobil Pick-up)'],
            ['name' => 'Golongan V-A (Bus Sedang)'],
        ];

        foreach ($categories as $category) {
            VehicleCategory::create($category);
        }
    }
}