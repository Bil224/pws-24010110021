<?php

namespace Database\Seeders;

use App\Models\Province;
use Illuminate\Database\Seeder;

class ProvinceSeeder extends Seeder
{
    public function run(): void
    {
        $provinces = [
            [
                'code' => 'NTB',
                'name' => 'Nusa Tenggara Barat',
            ],
            [
                'code' => 'NTT',
                'name' => 'Nusa Tenggara Timur',
            ],
            [
                'code' => '63',
                'name' => 'Kalimantan Selatan',
            ],
        ];

        foreach ($provinces as $province) {
            Province::updateOrCreate(
                ['code' => $province['code']],
                ['name' => $province['name']]
            );
        }
    }
}
